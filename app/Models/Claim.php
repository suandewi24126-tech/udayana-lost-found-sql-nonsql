<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; //Menggunakan Eloquent standar Laravel (SQL)
use Illuminate\Database\Eloquent\Relations\BelongsTo; 

#[Fillable([
    'user_id',
    'found_item_id',
    'message',
    'photo_path',
    'status',
    'admin_note',
])]
class Claim extends Model
{
    /** @use HasFactory<\Database\Factories\ClaimFactory> */
    use HasFactory;

    protected $connection = 'mysql';  //Mengarahkan tabel claims ke database MySQL

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class); 
    }
     //Jembatan dari MySQL (claims.found_item_id) ke MongoDB (found_items._id)
    public function foundItem(): BelongsTo
    {
        // found_item_id berisi ObjectId (string) dari koleksi found_items di MongoDB
        return $this->belongsTo(FoundItem::class, 'found_item_id', '_id');
    }
}
