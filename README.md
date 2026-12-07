# Udayana Lost & Found (Arsitektur Hybrid SQL + NoSQL)

Aplikasi pelaporan dan pencarian barang hilang/ditemukan di lingkungan Universitas Udayana berbasis **Laravel 13** dengan dua database: **MySQL** (relasional) dan **MongoDB 7.0** (NoSQL).

## Arsitektur Database
- **MySQL (`lost_found`):** Menyimpan data terstruktur dan berelasi (`users`, `categories`, `claims`) dengan jaminan integritas referensial serta unique constraint klaim ganda.
- **MongoDB (`udayana_lost_found`):** Menyimpan dokumen laporan barang (`lost_items`, `found_items`) dengan atribut dinamis, riwayat perubahan status tertanam (`riwayat_status`), pencarian teks (`$text`), koordinat geospasial GeoJSON (`2dsphere` / `$near`), dan aggregation pipeline.

## Menjalankan Proyek
1. Jalankan container Docker MySQL (`3306`) dan MongoDB (`27017`).
2. Salin `.env.example` menjadi `.env`, sesuaikan kredensial database, lalu jalankan `php artisan key:generate`.
3. Jalankan migrasi dan pembuatan indeks MongoDB dengan perintah `php artisan migrate` dan `php artisan mongo:indexes`.
4. Jalankan server lokal menggunakan `php artisan serve`.
