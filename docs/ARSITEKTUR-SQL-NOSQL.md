# Arsitektur Database: SQL dan NoSQL

Sistem Lost & Found memakai dua jenis database. Pembagiannya mengikuti sifat data.

| Data | Database | Alasan |
|---|---|---|
| `users`, `categories`, sesi, cache, queue | MySQL / MariaDB (SQL) | Data relasional dan stabil; autentikasi memakai tabel SQL bawaan Laravel |
| `claims` (klaim) | MySQL / MariaDB (SQL) | Ada unique `(user_id, found_item_id)`, dan admin memverifikasi klaim per user |
| `lost_items` (laporan hilang) | MongoDB (NoSQL) | Atribut berbeda per kategori, koordinat GeoJSON, dan riwayat status |
| `found_items` (laporan temuan) | MongoDB (NoSQL) | Sama seperti di atas, plus pencarian teks dan query `$near` |

## Model data di MongoDB

Dokumen `found_items` contoh:

```js
{
  _id: ObjectId("..."),
  user_id: 1042,                       // id user di SQL (tanpa foreign key)
  category_id: 1,                      // id kategori di SQL
  category: "Elektronik",
  item_name: "HP Samsung Galaxy A54",
  location: "Kantin Fakultas Teknik",
  description: "Casing bening, layar retak di pojok kiri",
  status: "dikembalikan",
  atribut: { merek: "Samsung", imei_serial: "352xxxxxxxxxxxx", warna: "biru" },
  lokasi: { type: "Point", coordinates: [115.2201, -8.6499] },
  lost_item_id: ObjectId("..."),       // tautan ke lost_items
  riwayat_status: [                    // embedded, bertambah setiap status berubah
    { dari: null, ke: "ditemukan", oleh: 1042, waktu: "2026-11-28T09:20:00+00:00" },
    { dari: "ditemukan", ke: "dikembalikan", oleh: 1042, waktu: "2026-11-28T10:05:00+00:00" }
  ],
  created_at: ISODate("..."),
  updated_at: ISODate("...")
}
```

Atribut dinamis: field di `atribut` tidak harus sama antar dokumen. Formulir menampilkan
field sesuai kategori (`config/item_attributes.php`), dan pengguna bisa menambah atribut bebas.

## Kueri NoSQL yang dipakai aplikasi

| Fitur | Di mana | Teknik MongoDB |
|---|---|---|
| Cari barang dari kata kunci | `ItemSearchService::cariTeks()`, halaman daftar | `$text` + `textScore` |
| Barang temuan di sekitar lokasi hilang | `ItemSearchService::dekatLokasi()`, halaman detail laporan hilang | `$near` + `2dsphere` |
| Statistik per kategori | `ItemSearchService::ringkasanPerKategori()`, dashboard admin | `aggregate` (`$group`, `$cond`, `$in`) |
| Riwayat status | `MongoItem::booted()` | Array embedded dan `$push` lewat event `updating` |

## Konsistensi lintas database

Tidak ada transaksi yang melibatkan MySQL dan MongoDB sekaligus. Akibatnya:

- `claims.found_item_id` menyimpan ObjectId sebagai string. Tidak ada foreign key, dan validitasnya dicek di aplikasi.
- Saat user dihapus, `User::booted()` mengosongkan `user_id` pada laporan MongoDB (mengganti `ON DELETE SET NULL`).
- Klaim diajukan di SQL, lalu status barang di MongoDB diubah. Jika salah satu gagal, data bisa tidak sinkron. Ini trade-off yang perlu dibahas.

## Langkah menjalankan

1. Pasang ekstensi PHP `mongodb` dan jalankan server MongoDB.
2. `composer require mongodb/laravel-mongodb` (pilih versi yang kompatibel dengan Laravel 13 di Packagist).
3. Isi `.env`: `DB_CONNECTION=mysql`, `MONGODB_URI`, `MONGODB_DATABASE`.
4. `php artisan migrate` (menjalankan migrasi `prepare_claims_for_mongodb_items`).
5. `php artisan mongo:indexes`.
6. Jika ada data lama di tabel SQL: `php artisan items:pindah-ke-mongo`.
7. Demo kueri: `mongosh ... --file docs/mongodb/indeks-dan-kueri.js`.

Tabel `lost_items` dan `found_items` di SQL tidak dihapus otomatis. Hapus manual setelah data di MongoDB diverifikasi.
