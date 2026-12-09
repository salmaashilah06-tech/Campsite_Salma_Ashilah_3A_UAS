<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    // Menentukan kolom yang boleh diisi
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'address',
        'price_per_night',
        'capacity',
        'image',
        'is_active',
    ];

    // Relasi lokasi dimiliki oleh satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi lokasi memiliki banyak data ketersediaan
    public function availabilities()
    {
        return $this->hasMany(LocationAvailability::class);
    }

    // Relasi lokasi memiliki banyak pemesanan
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
