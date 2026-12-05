<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * claims.found_item_id sebelumnya foreign key ke tabel found_items (SQL).
 * Barang ditemukan sekarang ada di MongoDB, jadi kolom ini menyimpan
 * ObjectId dalam bentuk string tanpa foreign key.
 *
 * Catatan: jalankan migrasi ini sebelum `php artisan items:pindah-ke-mongo`
 * karena perintah itu menulis id Mongo ke kolom ini.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('claims', function (Blueprint $table) {
            $table->dropForeign(['found_item_id']);
        });

        Schema::table('claims', function (Blueprint $table) {
            $table->string('found_item_id', 24)->change();
        });
    }

    public function down(): void
    {
        throw new \RuntimeException('Migrasi ini tidak bisa dibalik karena id barang sudah berbentuk ObjectId.');
    }
};
