<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PerbaikiFormatItem extends Command
{
    protected $signature = 'items:perbaiki-format';

    protected $description = 'Mengonversi field atribut dan riwayat_status dari string JSON menjadi objek/array BSON asli serta menyeragamkan category_id menjadi integer.';

    public function handle(): int
    {
        $conn = DB::connection('mongodb');
        $db   = method_exists($conn, 'getDatabase') ? $conn->getDatabase() : $conn->getMongoDB();

        foreach (['lost_items', 'found_items'] as $namaKoleksi) {
            $koleksi     = $db->selectCollection($namaKoleksi);
            $totalDiubah = 0;

            foreach ($koleksi->find([]) as $doc) {
                $updates = [];

                if (isset($doc['atribut']) && is_string($doc['atribut'])) {
                    $decoded = json_decode($doc['atribut'], true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        $updates['atribut'] = empty($decoded) ? (object) [] : $decoded;
                    }
                }

                if (isset($doc['riwayat_status']) && is_string($doc['riwayat_status'])) {
                    $decoded = json_decode($doc['riwayat_status'], true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        $updates['riwayat_status'] = array_values($decoded);
                    }
                }

                if (isset($doc['lokasi']) && is_string($doc['lokasi'])) {
                    $decoded = json_decode($doc['lokasi'], true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        $updates['lokasi'] = $decoded;
                    }
                }

                if (isset($doc['category_id']) && ! is_int($doc['category_id']) && is_numeric($doc['category_id'])) {
                    $updates['category_id'] = (int) $doc['category_id'];
                }

                if (! empty($updates)) {
                    $koleksi->updateOne(
                        ['_id' => $doc['_id']],
                        ['$set' => $updates]
                    );
                    $totalDiubah++;
                }
            }

            $this->info("Koleksi {$namaKoleksi}: {$totalDiubah} dokumen berhasil diperbarui.");
        }

        return self::SUCCESS;
    }
}
