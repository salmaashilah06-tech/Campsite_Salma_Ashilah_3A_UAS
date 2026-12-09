<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    // Menentukan kolom yang boleh diisi
    protected $fillable = [
        'booking_id',
        'payment_method',
        'amount',
        'payment_proof',
        'status',
    ];

    // Relasi pembayaran dimiliki oleh satu pemesanan
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
