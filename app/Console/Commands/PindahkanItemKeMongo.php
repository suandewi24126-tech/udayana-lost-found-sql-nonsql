<?php

namespace App\Console\Commands;

use App\Models\FoundItem;
use App\Models\LostItem;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Menyalin data barang dari tabel SQL lama (lost_items, found_items) ke MongoDB,
 * lalu memperbarui claims.found_item_id ke id baru (ObjectId).
 *
 * Aman dijalankan ulang: dokumen yang sudah ada (legacy_id sama) dilewati.
 * Tabel SQL lama tidak dihapus oleh perintah ini.
 */
class PindahkanItemKeMongo extends Command
{
    protected $signature = 'items:pindah-ke-mongo';

    protected $description = 'Salin lost_items dan found_items dari SQL ke MongoDB, dan perbarui klaim';

    public function handle(): int
    {
        if (! Schema::hasTable('lost_items') || ! Schema::hasTable('found_items')) {
            $this->info('Tabel SQL lama tidak ditemukan. Tidak ada data yang dipindahkan.');

            return self::SUCCESS;
        }

        $petaHilang = [];
        foreach (DB::table('lost_items')->orderBy('id')->get() as $baris) {
            $dokumen = LostItem::where('legacy_id', (int) $baris->id)->first();

            if (! $dokumen) {
                $dokumen = LostItem::create($this->dataLost($baris));
            }

            $petaHilang[(int) $baris->id] = (string) $dokumen->id;
        }
        $this->info(count($petaHilang).' laporan barang hilang diproses.');

        $petaTemuan = [];
        foreach (DB::table('found_items')->orderBy('id')->get() as $baris) {
            $dokumen = FoundItem::where('legacy_id', (int) $baris->id)->first();

            if (! $dokumen) {
                $dokumen = FoundItem::create($this->dataFound($baris, $petaHilang));
            }

            $petaTemuan[(int) $baris->id] = (string) $dokumen->id;
        }
        $this->info(count($petaTemuan).' laporan barang ditemukan diproses.');

        // Klaim di SQL masih menunjuk id lama (integer sebagai string). Ganti ke id Mongo.
        $klaimDiperbarui = 0;
        foreach ($petaTemuan as $idLama => $idBaru) {
            $klaimDiperbarui += DB::table('claims')
                ->where('found_item_id', (string) $idLama)
                ->update(['found_item_id' => $idBaru]);
        }
        $this->info("{$klaimDiperbarui} klaim diperbarui ke id MongoDB.");

        $this->warn('Verifikasi data di MongoDB. Setelah yakin, tabel lost_items dan found_items boleh dihapus secara manual.');

        return self::SUCCESS;
    }

    private function dataLost(object $baris): array
    {
        return [
            'legacy_id'     => (int) $baris->id,
            'user_id'       => $baris->user_id,
            'category_id'   => $baris->category_id,
            'item_name'     => $baris->item_name,
            'category'      => $baris->category,
            'incident_date' => $this->tanggal($baris->incident_date),
            'location'      => $baris->location,
            'description'   => $baris->description,
            'photo_path'    => $baris->photo_path,
            'reporter_name' => $baris->reporter_name,
            'phone'         => $baris->phone,
            'status'        => $baris->status,
            'atribut'       => [],
            'dicari_at'     => $this->tanggal($baris->dicari_at),
            'ditemukan_at'  => $this->tanggal($baris->ditemukan_at),
            'selesai_at'    => $this->tanggal($baris->selesai_at),
            'created_at'    => $this->tanggal($baris->created_at),
            'updated_at'    => $this->tanggal($baris->updated_at),
        ];
    }

    private function dataFound(object $baris, array $petaHilang): array
    {
        return [
            'legacy_id'       => (int) $baris->id,
            'user_id'         => $baris->user_id,
            'category_id'     => $baris->category_id,
            'lost_item_id'    => $baris->lost_item_id ? ($petaHilang[(int) $baris->lost_item_id] ?? null) : null,
            'item_name'       => $baris->item_name,
            'category'        => $baris->category,
            'incident_date'   => $this->tanggal($baris->incident_date),
            'location'        => $baris->location,
            'description'     => $baris->description,
            'photo_path'      => $baris->photo_path,
            'reporter_name'   => $baris->reporter_name,
            'phone'           => $baris->phone,
            'status'          => $baris->status,
            'atribut'         => [],
            'diklaim_at'      => $this->tanggal($baris->diklaim_at),
            'dikembalikan_at' => $this->tanggal($baris->dikembalikan_at),
            'selesai_at'      => $this->tanggal($baris->selesai_at),
            'created_at'      => $this->tanggal($baris->created_at),
            'updated_at'      => $this->tanggal($baris->updated_at),
        ];
    }

    private function tanggal(?string $nilai): ?Carbon
    {
        return filled($nilai) ? Carbon::parse($nilai) : null;
    }
}
