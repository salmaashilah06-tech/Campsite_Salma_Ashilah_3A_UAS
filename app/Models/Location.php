<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'address',
        'price_per_night',
        'capacity',
        'total_slots',
        'image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'total_slots' => 'integer',
        'capacity' => 'integer',
        'price_per_night' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function availabilities()
    {
        return $this->hasMany(LocationAvailability::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
