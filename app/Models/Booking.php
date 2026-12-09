<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Booking extends Model
{
    // Menentukan kolom yang boleh diisi
    protected $fillable = [
        'user_id',
        'location_id',
        'booking_code',
        'check_in_date',
        'check_out_date',
        'guest_count',
        'slot_count',
        'total_price',
        'status',
        'notes',
    ];

    // Relasi pemesanan dimiliki oleh satu pengguna
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi pemesanan dimiliki oleh satu lokasi
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    // Relasi pemesanan memiliki satu pembayaran
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // Relasi pemesanan memiliki satu data check-in
    public function checkIn()
    {
        return $this->hasOne(CheckIn::class);
    }

    // Relasi pemesanan memiliki satu data check-out
    public function checkOut()
    {
        return $this->hasOne(CheckOut::class);
    }

    // Membatalkan pemesanan dan mengembalikan slot ke tanggal-tanggalnya
    public function batalkan(): bool
    {
        // Pemesanan yang sudah dibatalkan atau selesai tidak bisa dibatalkan lagi
        if (in_array($this->status, ['cancelled', 'completed'])) {
            return false;
        }

        DB::transaction(function () {
            $masuk  = Carbon::parse($this->check_in_date);
            $keluar = Carbon::parse($this->check_out_date);
            $malam  = (int) $masuk->diffInDays($keluar);

            // Tanggal malam menginap (tanggal check-out tidak dihitung)
            $tanggal = [];
            for ($i = 0; $i < $malam; $i++) {
                $tanggal[] = $masuk->copy()->addDays($i)->toDateString();
            }

            // Kembalikan slot yang tadinya dikurangi saat pemesanan dibuat
            LocationAvailability::where('location_id', $this->location_id)
                ->whereIn('date', $tanggal)
                ->increment('available_slots', $this->slot_count);

            $this->update(['status' => 'cancelled']);
        });

        return true;
    }
}