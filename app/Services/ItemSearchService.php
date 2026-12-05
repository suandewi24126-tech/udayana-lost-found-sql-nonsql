<?php

namespace App\Services;

use App\Models\FoundItem;
use App\Models\LostItem;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use MongoDB\BSON\ObjectId;

/**
 * Kueri khas NoSQL untuk laporan barang di MongoDB:
 *  - cariTeks()           : pencocokan teks memakai text index ($text)
 *  - dekatLokasi()        : barang di sekitar koordinat memakai $near (2dsphere)
 *  - ringkasanPerKategori : agregasi statistik per kategori ($group)
 */
class ItemSearchService
{
    /**
     * Cari laporan berdasarkan kata kunci. Hasil diurutkan dari yang paling relevan.
     * $filter tambahan (misal ['category' => 'Elektronik']) ikut dicocokkan.
     */
    public function cariTeks(string $modelClass, string $kata, array $filter = [], int $perPage = 12): LengthAwarePaginator
    {
        $kata    = trim($kata);
        $halaman = max(1, (int) request('page', 1));

        $idUrut = [];

        if ($kata !== '') {
            $kursor = $modelClass::raw(fn ($koleksi) => $koleksi->find(
                array_merge(['$text' => ['$search' => $kata]], $filter),
                [
                    'projection' => ['score' => ['$meta' => 'textScore']],
                    'sort'       => ['score' => ['$meta' => 'textScore']],
                    'limit'      => 200, // batas aman; paginasi dilakukan di aplikasi
                ]
            ));

            foreach ($kursor as $dokumen) {
                $idUrut[] = (string) $dokumen['_id'];
            }
        }

        $potongan = array_slice($idUrut, ($halaman - 1) * $perPage, $perPage);

        return new LengthAwarePaginator(
            $this->muatBerurutan($modelClass, $potongan),
            count($idUrut),
            $perPage,
            $halaman,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }

    /**
     * Barang temuan dalam radius $meter dari titik (lng, lat), diurutkan dari yang terdekat.
     */
    public function dekatLokasi(string $modelClass, float $lng, float $lat, int $meter = 500, int $batas = 10): Collection
    {
        $kursor = $modelClass::raw(fn ($koleksi) => $koleksi->find(
            [
                'lokasi' => [
                    '$near' => [
                        '$geometry'    => ['type' => 'Point', 'coordinates' => [$lng, $lat]],
                        '$maxDistance' => $meter,
                    ],
                ],
            ],
            ['limit' => $batas]
        ));

        $ids = [];
        foreach ($kursor as $dokumen) {
            $ids[] = (string) $dokumen['_id'];
        }

        return $this->muatBerurutan($modelClass, $ids);
    }

    /**
     * Statistik per kategori: jumlah laporan hilang, jumlah temuan, dan temuan yang sudah dikembalikan.
     * Kategori diambil dari field "category" (nama) di dokumen MongoDB.
     */
    public function ringkasanPerKategori(): Collection
    {
        $ringkasan = [];

        $hilang = LostItem::raw(fn ($koleksi) => $koleksi->aggregate([
            ['$group' => ['_id' => '$category', 'total' => ['$sum' => 1]]],
        ]));

        foreach ($hilang as $baris) {
            $nama = (string) $baris['_id'];
            $ringkasan[$nama]['kategori'] = $nama;
            $ringkasan[$nama]['hilang']   = (int) $baris['total'];
        }

        $temuan = FoundItem::raw(fn ($koleksi) => $koleksi->aggregate([
            ['$group' => [
                '_id'          => '$category',
                'total'        => ['$sum' => 1],
                'dikembalikan' => ['$sum' => ['$cond' => [
                    ['$in' => ['$status', ['dikembalikan', 'selesai']]], 1, 0,
                ]]],
            ]],
        ]));

        foreach ($temuan as $baris) {
            $nama = (string) $baris['_id'];
            $ringkasan[$nama]['kategori']     = $nama;
            $ringkasan[$nama]['ditemukan']    = (int) $baris['total'];
            $ringkasan[$nama]['dikembalikan'] = (int) $baris['dikembalikan'];
        }

        return collect($ringkasan)
            ->map(fn (array $r) => array_merge(
                ['kategori' => '', 'hilang' => 0, 'ditemukan' => 0, 'dikembalikan' => 0],
                $r
            ))
            ->sortByDesc('ditemukan')
            ->values();
    }

    /** Ambil model sesuai urutan $ids (satu query, urutan dikembalikan dari daftar id). */
    private function muatBerurutan(string $modelClass, array $ids): Collection
    {
        if ($ids === []) {
            return collect();
        }

        $model = $modelClass::whereIn('_id', array_map(fn (string $id) => new ObjectId($id), $ids))
            ->get()
            ->keyBy(fn ($m) => (string) $m->getKey());

        return collect($ids)
            ->map(fn (string $id) => $model->get($id))
            ->filter()
            ->values();
    }
}
