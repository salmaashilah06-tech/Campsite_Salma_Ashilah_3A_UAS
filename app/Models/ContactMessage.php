<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    // Menentukan kolom yang boleh diisi
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'subject',
        'message',
        'status',
    ];

    // Relasi pesan dimiliki oleh satu pengguna
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
