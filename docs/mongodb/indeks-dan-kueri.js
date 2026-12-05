// ============================================================================
// Demo kueri NoSQL untuk Lost & Found (MongoDB)
// Jalankan setelah aplikasi memakai koneksi MongoDB:
//   mongosh "mongodb://127.0.0.1:27017/udayana_lost_found" --file docs/mongodb/indeks-dan-kueri.js
// Index juga bisa dibuat lewat: php artisan mongo:indexes
// ============================================================================

// ---------------------------------------------------------------------------
// 1. Index
// ---------------------------------------------------------------------------
db.lost_items.createIndex(
  { item_name: "text", location: "text", description: "text" },
  { name: "teks_lost_items", default_language: "none" }   // tidak ada stemming Indonesia di MongoDB
);
db.found_items.createIndex(
  { item_name: "text", location: "text", description: "text" },
  { name: "teks_found_items", default_language: "none" }
);
db.lost_items.createIndex({ lokasi: "2dsphere" }, { name: "geo_lost_items" });
db.found_items.createIndex({ lokasi: "2dsphere" }, { name: "geo_found_items" });

// ---------------------------------------------------------------------------
// 2. Pencocokan teks: laporan hilang vs barang temuan
// ---------------------------------------------------------------------------
db.found_items.find(
  { $text: { $search: "samsung biru casing" }, status: "ditemukan" },
  { score: { $meta: "textScore" }, item_name: 1, location: 1 }
)
  .sort({ score: { $meta: "textScore" } })
  .limit(10);

// ---------------------------------------------------------------------------
// 3. Barang temuan di sekitar lokasi kehilangan ($near, dalam meter)
//    Koordinat [lng, lat]: contoh titik di sekitar Denpasar
// ---------------------------------------------------------------------------
db.found_items.find({
  lokasi: {
    $near: {
      $geometry: { type: "Point", coordinates: [115.2200, -8.6500] },
      $maxDistance: 500
    }
  }
}, { item_name: 1, location: 1 }).limit(10);

// ---------------------------------------------------------------------------
// 4. Statistik per kategori (aggregation)
// ---------------------------------------------------------------------------
db.found_items.aggregate([
  { $group: {
      _id: "$category",
      total: { $sum: 1 },
      dikembalikan: { $sum: { $cond: [{ $in: ["$status", ["dikembalikan", "selesai"]] }, 1, 0] } }
  } },
  { $project: {
      kategori: "$_id",
      total: 1,
      dikembalikan: 1,
      persen_kembali: { $round: [{ $multiply: [{ $divide: ["$dikembalikan", "$total"] }, 100] }, 1] }
  } },
  { $sort: { total: -1 } }
]);

// ---------------------------------------------------------------------------
// 5. Riwayat status yang tersimpan di dalam dokumen (embedded array)
// ---------------------------------------------------------------------------
db.found_items.findOne(
  { status: { $in: ["dikembalikan", "selesai"] } },
  { item_name: 1, status: 1, riwayat_status: 1 }
);

// ---------------------------------------------------------------------------
// 6. Atribut berbeda per kategori: tiap dokumen punya field sendiri
// ---------------------------------------------------------------------------
db.found_items.find({ "atribut.imei_serial": { $exists: true } }, { item_name: 1, atribut: 1 });
db.found_items.find({ "atribut.nomor_dokumen": { $exists: true } }, { item_name: 1, atribut: 1 });
