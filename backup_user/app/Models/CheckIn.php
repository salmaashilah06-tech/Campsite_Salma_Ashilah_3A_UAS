<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CheckIn extends Model
{
    // Menentukan kolom yang boleh diisi
    protected $fillable = [
        'booking_id',
        'verified_by',
        'checked_in_at',
        'status',
    ];

    protected $casts = [
        'checked_in_at' => 'datetime',
    ];

    // Relasi check-in dimiliki oleh satu pemesanan
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    // Relasi check-in diverifikasi oleh admin
    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
