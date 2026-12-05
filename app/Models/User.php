<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'avatar_path',
    'email',
    'phone',
    'role',
    'nim',
    'tahun_angkatan',
    'program_studi',
    'fakultas',
    'bio',
    'password',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    protected $connection = 'mysql';

    use HasFactory, Notifiable;

    protected static function booted(): void
    {
        // Pengganti ON DELETE SET NULL: laporan di MongoDB tidak punya foreign key.
        static::deleting(function (User $user) {
            LostItem::where('user_id', $user->id)->update(['user_id' => null]);
            FoundItem::where('user_id', $user->id)->update(['user_id' => null]);
        });
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}



