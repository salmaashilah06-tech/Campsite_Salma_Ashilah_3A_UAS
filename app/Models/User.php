<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Kolom yang boleh diisi
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    // Kolom yang disembunyikan
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Pengaturan tipe data
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi User dengan Booking
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Relasi User dengan ContactMessage
    public function contactMessages()
    {
        return $this->hasMany(ContactMessage::class);
    }

    // Memeriksa apakah akun merupakan Admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
