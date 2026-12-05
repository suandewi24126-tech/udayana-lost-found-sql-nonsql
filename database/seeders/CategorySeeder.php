<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Kategori disimpan di SQL. Relasi barang (MongoDB) memakai category_id dari tabel ini.
 */
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Elektronik', 'Dokumen', 'Aksesori', 'Kunci', 'Lainnya'] as $category) {
            DB::table('categories')->updateOrInsert(
                ['category' => $category],
                ['updated_at' => now(), 'created_at' => now()]
            );
        }
    }
}
