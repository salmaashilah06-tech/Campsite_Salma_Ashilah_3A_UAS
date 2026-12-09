<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Menentukan kolom yang boleh diisi
    protected $fillable = [
        'name',
        'description',
    ];

    // Relasi kategori memiliki banyak lokasi
    public function locations()
    {
        return $this->hasMany(Location::class);
    }
}
