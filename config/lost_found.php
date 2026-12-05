<?php

return [
    /*
    | Titik pusat kampus. Dipakai seeder untuk membuat koordinat dummy.
    | Nilai default hanya perkiraan area Denpasar; ganti lewat .env.
    */
    'pusat_kampus' => [
        'lat' => (float) env('LOST_FOUND_PUSAT_LAT', -8.6500),
        'lng' => (float) env('LOST_FOUND_PUSAT_LNG', 115.2200),
    ],

    // Radius (meter) untuk query $near: barang temuan di sekitar laporan hilang.
    'radius_pencarian_meter' => (int) env('LOST_FOUND_RADIUS_METER', 500),
];
