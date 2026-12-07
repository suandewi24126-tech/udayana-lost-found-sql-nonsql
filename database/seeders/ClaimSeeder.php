<?php

namespace Database\Seeders;

use App\Models\Claim;
use App\Models\FoundItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class ClaimSeeder extends Seeder
{
    public function run(): void
    {
        $users      = User::where('role', '!=', 'admin')->get();
        if ($users->isEmpty()) {
            $users = User::all();
        }
        $foundItems = FoundItem::all();

        if ($users->isEmpty() || $foundItems->isEmpty()) {
            return;
        }

        // 1. Pastikan setiap FoundItem berstatus 'dikembalikan' atau 'selesai' punya klaim 'diterima'.
        foreach ($foundItems->whereIn('status', ['dikembalikan', 'selesai']) as $item) {
            $sudahAda = Claim::where('found_item_id', $item->id)
                ->where('status', 'diterima')
                ->exists();

            if (! $sudahAda) {
                $kandidat = $users->where('id', '!=', $item->user_id);
                $claimer  = ($kandidat->isNotEmpty() ? $kandidat : $users)->random();

                Claim::firstOrCreate(
                    [
                        'user_id'       => $claimer->id,
                        'found_item_id' => $item->id,
                    ],
                    [
                        'message'    => $this->randomMessage(),
                        'status'     => 'diterima',
                        'admin_note' => null,
                        'photo_path' => null,
                    ]
                );
            }
        }

        // 2. Pastikan setiap FoundItem berstatus 'diklaim' punya minimal satu klaim 'menunggu'.
        foreach ($foundItems->where('status', 'diklaim') as $item) {
            $sudahAda = Claim::where('found_item_id', $item->id)
                ->where('status', 'menunggu')
                ->exists();

            if (! $sudahAda) {
                $kandidat = $users->where('id', '!=', $item->user_id);
                $claimer  = ($kandidat->isNotEmpty() ? $kandidat : $users)->random();

                Claim::firstOrCreate(
                    [
                        'user_id'       => $claimer->id,
                        'found_item_id' => $item->id,
                    ],
                    [
                        'message'    => $this->randomMessage(),
                        'status'     => 'menunggu',
                        'admin_note' => null,
                        'photo_path' => null,
                    ]
                );
            }
        }
    }

    private function randomMessage(): string
    {
        $messages = [
            'Halo, saya sangat yakin barang ini adalah milik saya. Saya kehilangan barang tersebut di sekitar area yang sama persis seperti yang disebutkan kemarin siang. Sebagai bukti tambahan, ada goresan kecil di bagian ujung barang tersebut.',
            'Selamat pagi/siang, barang yang ditemukan ini memiliki ciri-ciri yang cocok dengan milik saya. Di dalamnya terdapat tanda pengenal khusus yang bisa saya sebutkan detail spesifiknya saat verifikasi langsung.',
            'Saya kehilangan barang ini dua hari yang lalu saat terburu-buru menuju kelas. Saya memiliki foto pendukung dan siap datang langsung ke lokasi untuk membuktikan kepemilikan barang ini.',
            'Ini benar-benar barang saya yang hilang. Terdapat tanda khusus berupa inisial nama saya di bagian bawahnya. Saya sangat berharap barang ini bisa dikembalikan.',
        ];

        return $messages[array_rand($messages)];
    }
}
