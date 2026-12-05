<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Helper untuk formulir laporan barang: aturan validasi atribut dan koordinat,
 * serta penyusunan dokumen atribut dan GeoJSON.
 */
final class ItemPayload
{
    public static function rules(): array
    {
        return [
            'atribut'                  => ['nullable', 'array'],
            'atribut.*'                => ['nullable', 'string', 'max:200'],
            'atribut_tambahan'         => ['nullable', 'array', 'max:10'],
            'atribut_tambahan.*.nama'  => ['nullable', 'string', 'max:40'],
            'atribut_tambahan.*.nilai' => ['nullable', 'string', 'max:200'],
            'latitude'                 => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude'                => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
        ];
    }

    /** Gabungkan atribut kategori dan atribut tambahan menjadi satu objek bebas. */
    public static function atribut(Request $request): array
    {
        $hasil = [];

        foreach ((array) $request->input('atribut', []) as $kunci => $nilai) {
            $kunci = self::kunci($kunci);
            $nilai = trim((string) $nilai);

            if ($kunci !== '' && $nilai !== '') {
                $hasil[$kunci] = $nilai;
            }
        }

        foreach ((array) $request->input('atribut_tambahan', []) as $baris) {
            if (! is_array($baris)) {
                continue;
            }

            $nama  = self::kunci($baris['nama'] ?? '');
            $nilai = trim((string) ($baris['nilai'] ?? ''));

            if ($nama !== '' && $nilai !== '') {
                $hasil[$nama] = $nilai;
            }
        }

        return $hasil;
    }

    /** GeoJSON Point [lng, lat], atau null jika koordinat tidak diisi. */
    public static function lokasi(Request $request): ?array
    {
        $lat = $request->input('latitude');
        $lng = $request->input('longitude');

        if (! filled($lat) || ! filled($lng)) {
            return null;
        }

        return ['type' => 'Point', 'coordinates' => [(float) $lng, (float) $lat]];
    }

    /** Cari dokumen berdasarkan id string. Mengembalikan null jika format id salah atau tidak ada. */
    public static function temukan(string $modelClass, mixed $id): ?Model
    {
        $id = (string) $id;

        return preg_match('/^[a-f0-9]{24}$/i', $id) ? $modelClass::find($id) : null;
    }

    private static function kunci(mixed $teks): string
    {
        return preg_replace('/[^a-z0-9_]/', '', Str::snake(trim((string) $teks))) ?? '';
    }
}
