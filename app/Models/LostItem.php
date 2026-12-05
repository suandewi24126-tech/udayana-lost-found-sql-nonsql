<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Laporan barang hilang. Disimpan di MongoDB (koleksi lost_items).
 * Status alur: hilang → dicari → ditemukan → selesai
 */
#[Fillable([
    'user_id',
    'category_id',
    'item_name',
    'category',
    'incident_date',
    'location',
    'description',
    'photo_path',
    'reporter_name',
    'phone',
    'status',
    'atribut',
    'lokasi',
    'dicari_at',
    'ditemukan_at',
    'selesai_at',
    'legacy_id',
])]
class LostItem extends MongoItem
{
    protected $collection = 'lost_items';

    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'incident_date' => 'date',
            'dicari_at'     => 'datetime',
            'ditemukan_at'  => 'datetime',
            'selesai_at'    => 'datetime',
        ]);
    }

    public function foundReports(): HasMany
    {
        return $this->hasMany(FoundItem::class, 'lost_item_id', '_id');
    }

    /** Laporan temuan terbaru untuk barang ini (dipakai di halaman Klaim Saya). */
    public function latestReport(): ?FoundItem
    {
        return $this->foundReports()->latest()->first();
    }
}
