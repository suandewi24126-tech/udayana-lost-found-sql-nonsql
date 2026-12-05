<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\LostItem;
use App\Models\FoundItem;
use App\Models\Claim;

class MyClaim extends Controller
{
    /**
     * Semua aktivitas user. Data barang ada di MongoDB, data klaim di SQL.
     * Relasi lintas database dimuat satu per satu di sini (tanpa with()),
     * karena eager loading belum tentu cocok untuk ObjectId lintas koneksi.
     */
    private function allItemsForUser()
    {
        $userId = Auth::id();

        // Laporan barang hilang yang dibuat user ini
        $lostItems = LostItem::where('user_id', $userId)
            ->latest()
            ->get()
            ->map(fn ($item) => (object) array_merge($item->toArray(), [
                'id'                => $item->id,
                'item_type'         => 'lost',
                'created_at'        => $item->created_at,
                'updated_at'        => $item->updated_at,
                'dicari_at'         => $item->dicari_at,
                'ditemukan_at'      => $item->ditemukan_at,
                'selesai_at'        => $item->selesai_at,
                'latestFoundReport' => $item->latestReport(),
            ]));

        // Laporan barang ditemukan yang dibuat user ini
        $foundItems = FoundItem::where('user_id', $userId)
            ->latest()
            ->get()
            ->map(function ($item) {
                $klaimDiterima = $item->acceptedClaim();
                $pelapor       = $klaimDiterima?->user;
                $pemilikHilang = $item->lostItem?->user;

                return (object) array_merge($item->toArray(), [
                    'id'                => $item->id,
                    'item_type'         => 'found',
                    'created_at'        => $item->created_at,
                    'updated_at'        => $item->updated_at,
                    'diklaim_at'        => $item->diklaim_at,
                    'dikembalikan_at'   => $item->dikembalikan_at,
                    'selesai_at'        => $item->selesai_at,
                    'accepted_claimer'  => $pelapor
                        ? (object) [
                            'name'        => $pelapor->name,
                            'phone'       => $pelapor->phone,
                            'message'     => $klaimDiterima->message,
                            'photo_path'  => $klaimDiterima->photo_path,
                            'avatar_path' => $pelapor->avatar_path,
                        ]
                        : null,
                    'linked_lost_item_owner' => $pemilikHilang
                        ? (object) [
                            'name'        => $pemilikHilang->name,
                            'phone'       => $pemilikHilang->phone,
                            'avatar_path' => $pemilikHilang->avatar_path,
                        ]
                        : null,
                ]);
            });

        // Klaim barang ditemukan yang diajukan user ini (data klaim di SQL)
        $claims = Claim::where('user_id', $userId)
            ->latest()
            ->get()
            ->map(function ($claim) {
                $temuan = $claim->foundItem;

                return (object) [
                    'id'               => $claim->id,
                    'item_name'        => $temuan?->item_name ?? '-',
                    'item_description' => $temuan?->description ?? '-',
                    'claim_message'    => $claim->message,
                    'description'      => $claim->message,
                    'status'           => $claim->status,
                    'photo_path'       => $temuan?->photo_path,
                    'claim_photo_path' => $claim->photo_path,
                    'incident_date'    => $temuan?->incident_date ?? $claim->created_at,
                    'category'         => $temuan?->category ?? '-',
                    'location'         => $temuan?->location ?? '-',
                    'phone'            => $temuan?->phone ?? null,
                    'found_item_id'    => $claim->found_item_id,
                    'item_type'        => 'claim',
                    'created_at'       => $claim->created_at,
                    'updated_at'       => $claim->updated_at,
                ];
            });

        return collect([])->concat($lostItems)->concat($foundItems)->concat($claims)->sortByDesc('incident_date')->values();
    }

    private function getCounts($allItems)
    {
        return [
            'totalLaporan'   => $allItems->where('item_type', 'lost')->count(),
            'totalDitemukan' => $allItems->where('item_type', 'found')->count(),
            'totalKlaim'     => $allItems->where('item_type', 'claim')->count(),
        ];
    }

    public function index()
    {
        $allItems = $this->allItemsForUser();
        $counts = $this->getCounts($allItems);

        return view('MyClaim.semua_aktivitas', array_merge(['items' => $allItems], $counts));
    }

    public function laporan()
    {
        $allItems = $this->allItemsForUser();
        $laporan  = $allItems->where('item_type', 'lost')->values();
        $counts = $this->getCounts($allItems);

        return view('MyClaim.laporan', array_merge(['items' => $laporan], $counts));
    }

    public function ditemukan()
    {
        $allItems = $this->allItemsForUser();
        $ditemukan = $allItems->where('item_type', 'found')->values();
        $counts = $this->getCounts($allItems);

        return view('MyClaim.ditemukan', array_merge(['items' => $ditemukan], $counts));
    }

    public function status()
    {
        $allItems = $this->allItemsForUser();
        $klaim    = $allItems->where('item_type', 'claim')->values();
        $counts = $this->getCounts($allItems);

        return view('MyClaim.klaim', array_merge(['items' => $klaim], $counts));
    }
}
