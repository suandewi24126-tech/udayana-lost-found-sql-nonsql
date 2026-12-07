<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use MongoDB\Laravel\Eloquent\Model;

/**
 * Basis dokumen barang di MongoDB (NoSQL).
 *
 * Relasi ke tabel SQL (users, categories) tetap berjalan karena kolom
 * user_id dan category_id disimpan sebagai integer. Tidak ada foreign key
 * lintas database, jadi konsistensinya dijaga di level aplikasi.
 */
abstract class MongoItem extends Model
{
    use HasFactory;

    protected $connection = 'mongodb';

    protected function casts(): array
    {
        return [];
    }

    protected static function booted(): void
    {
        // Entri pertama riwayat dibuat bersama dokumen.
        static::creating(function (MongoItem $item) {
            if (isset($item->category_id) && $item->category_id !== '') {
                $item->category_id = (int) $item->category_id;
            }

            $item->riwayat_status = [[
                'dari'  => null,
                'ke'    => $item->status,
                'oleh'  => Auth::id(),
                'waktu' => now()->toIso8601String(),
            ]];
        });

        // Setiap perubahan status ditambahkan ke array riwayat di dokumen yang sama.
        static::updating(function (MongoItem $item) {
            if (isset($item->category_id) && $item->category_id !== '') {
                $item->category_id = (int) $item->category_id;
            }

            if (! $item->isDirty('status')) {
                return;
            }

            $rawRiwayat = $item->riwayat_status;
            $riwayat    = is_string($rawRiwayat)
                ? (json_decode($rawRiwayat, true) ?? [])
                : ($rawRiwayat ?? []);

            $riwayat[] = [
                'dari'  => $item->getOriginal('status'),
                'ke'    => $item->status,
                'oleh'  => Auth::id(),
                'waktu' => now()->toIso8601String(),
            ];

            $item->riwayat_status = $riwayat;
        });
    }

    /** $item->id dan route key selalu berupa string hex ObjectId. */
    public function getIdAttribute($value = null): string
    {
        $raw = $value ?? $this->attributes["id"] ?? $this->attributes["_id"] ?? null;

        if (is_object($raw) && method_exists($raw, "__toString")) {
            return (string) $raw;
        }

        if (is_array($raw) && isset($raw["$oid"])) {
            return (string) $raw["$oid"];
        }

        return (string) ($raw ?? "");
    }

    public function getRouteKey(): string
    {
        return (string) $this->getKey();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function categoryData(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
