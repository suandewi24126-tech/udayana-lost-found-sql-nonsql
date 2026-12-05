<?php

namespace Database\Seeders;

use App\Models\FoundItem;
use App\Models\LostItem;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat akun uji utama
        User::factory()->create([
            'name'          => 'Admin User',
            'email'         => 'admin@example.net',
            'nim'           => '2301010001',
            'tahun_angkatan'=> '2023',
            'program_studi' => 'Teknik Informatika',
            'fakultas'      => 'Teknik',
            'phone'         => '081234567890',
            'role'          => 'admin',
        ]);

        User::factory()->create([
            'name'          => 'Test User',
            'email'         => 'user@example.net',
            'nim'           => '2301010001',
            'tahun_angkatan'=> '2024',
            'program_studi' => 'Teknik Informatika',
            'fakultas'      => 'Teknik',
            'phone'         => '081234567890',
            'role'          => 'user',
        ]);

        // Buat 10 user tambahan dengan profil lengkap
        User::factory()->count(10)->create();

        // migrate:fresh hanya mereset SQL. Koleksi MongoDB dikosongkan di sini
        // agar seed berulang tidak menggandakan barang, lalu index dibuat ulang.
        LostItem::raw(fn ($koleksi) => $koleksi->deleteMany([]));
        FoundItem::raw(fn ($koleksi) => $koleksi->deleteMany([]));
        Artisan::call('mongo:indexes');

        // Seed data dalam urutan yang benar (dependencies first)
        $this->call([
            CategorySeeder::class,   // kategori
            FoundItemSeeder::class,  // barang ditemukan
            LostItemSeeder::class,   // barang hilang
            ClaimSeeder::class,      // klaim (bergantung pada found_items & users)
        ]);
    }
}
