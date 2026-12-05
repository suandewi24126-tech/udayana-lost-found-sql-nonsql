<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use MongoDB\BSON\ObjectId;

/**
 * Laporan barang ditemukan. Disimpan di MongoDB (koleksi found_items).
 * Status alur: ditemukan → diklaim → dikembalikan → selesai
 */
#[Fillable([
    'user_id',
    'category_id',
    'lost_item_id',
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
    'diklaim_at',
    'dikembalikan_at',
    'selesai_at',
    'legacy_id',
])]
class FoundItem extends MongoItem
{
    protected $collection = 'found_items';

    protected function casts(): array
    {
        return array_merge(parent::casts(), [
            'incident_date'   => 'date',
            'diklaim_at'      => 'datetime',
            'dikembalikan_at' => 'datetime',
            'selesai_at'      => 'datetime',
        ]);
    }

    /** lost_item_id disimpan sebagai ObjectId agar cocok dengan _id lost_items. */
    public function setLostItemIdAttribute($value): void
    {
        $this->attributes['lost_item_id'] = filled($value) ? new ObjectId((string) $value) : null;
    }

    public function getLostItemIdAttribute($value): ?string
    {
        return filled($value) ? (string) $value : null;
    }

    public function lostItem(): BelongsTo
    {
        return $this->belongsTo(LostItem::class, 'lost_item_id', '_id');
    }

    /**
     * Klaim paling relevan untuk barang ini. Klaim ada di SQL, jadi dicari
     * berdasarkan found_item_id (string). Diurutkan: diterima, menunggu, lalu lainnya.
     */
    public function acceptedClaim(): ?Claim
    {
        return Claim::where('found_item_id', $this->id)
            ->orderByRaw("CASE status WHEN 'diterima' THEN 1 WHEN 'menunggu' THEN 2 WHEN 'ditolak' THEN 3 ELSE 4 END")
            ->latest('updated_at')
            ->first();
    }
}
