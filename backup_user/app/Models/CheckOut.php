<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CheckOut extends Model
{
    // Menentukan kolom yang boleh diisi
    protected $fillable = [
        'booking_id',
        'verified_by',
        'checked_out_at',
        'status',
    ];

    protected $casts = [
        'checked_out_at' => 'datetime',
    ];

    // Relasi check-out dimiliki oleh satu pemesanan
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    // Relasi check-out diverifikasi oleh admin
    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}