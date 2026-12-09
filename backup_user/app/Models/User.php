<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Menentukan kolom yang boleh diisi
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    // Menyembunyikan data sensitif
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Mengatur tipe data kolom
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi pengguna memiliki banyak pemesanan
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Relasi pengguna memiliki banyak pesan kontak
    public function contactMessages()
    {
        return $this->hasMany(ContactMessage::class);
    }

    // Memeriksa apakah pengguna merupakan admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}
