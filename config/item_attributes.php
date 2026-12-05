<?php

/*
|--------------------------------------------------------------------------
| Atribut barang per kategori
|--------------------------------------------------------------------------
|
| Dokumen barang di MongoDB menyimpan atribut dalam field "atribut" yang
| bebas bentuknya. Daftar di bawah hanya menentukan field yang ditampilkan
| di formulir untuk tiap kategori. Atribut lain bisa ditambahkan bebas
| lewat isian "Atribut Tambahan" di formulir.
|
| Kunci = nama kategori di tabel categories (SQL)
| Nilai = [nama_field => label]
*/

return [
    'Elektronik' => [
        'merek'        => 'Merek',
        'model'        => 'Model / Tipe',
        'imei_serial'  => 'IMEI / Nomor Seri',
        'warna'        => 'Warna',
    ],

    'Dokumen' => [
        'nama_pemilik'  => 'Nama pada dokumen',
        'nomor_dokumen' => 'Nomor dokumen (NIM / NIK / No. Seri)',
        'instansi'      => 'Instansi / Fakultas',
    ],

    'Aksesori' => [
        'merek'  => 'Merek',
        'warna'  => 'Warna',
        'bahan'  => 'Bahan',
    ],

    'Kunci' => [
        'jenis'           => 'Jenis (motor / mobil / kamar)',
        'merek'           => 'Merek kunci / kendaraan',
        'warna_gantungan' => 'Warna gantungan',
    ],

    'Lainnya' => [
        'warna' => 'Warna',
    ],
];
