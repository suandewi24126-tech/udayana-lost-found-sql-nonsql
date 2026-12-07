# Udayana Lost & Found (MySQL + MongoDB)

Aplikasi pelaporan dan pencarian barang hilang/ditemukan di Universitas Udayana berbasis Laravel 13 dengan arsitektur hybrid MySQL (users, categories, claims) dan MongoDB 7.0 (lost_items, found_items).

## Cara Menjalankan
1. Jalankan container Docker MySQL (port 3306) dan MongoDB (port 27017).
2. Salin .env.example menjadi .env, sesuaikan kredensial, lalu jalankan php artisan key:generate.
3. Jalankan php artisan migrate dan php artisan mongo:indexes.
4. Jalankan server lokal dengan php artisan serve.
