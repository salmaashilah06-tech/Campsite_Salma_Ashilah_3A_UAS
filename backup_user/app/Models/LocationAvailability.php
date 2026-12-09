<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LocationAvailability extends Model
{
    protected $fillable = ['location_id', 'date', 'available_slots'];

    protected $casts = [
        'date' => 'date',
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}