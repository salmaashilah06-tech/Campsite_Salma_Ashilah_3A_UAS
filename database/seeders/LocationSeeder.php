<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;
use App\Models\Category;

class LocationSeeder extends Seeder
{
    // Mengisi data lokasi campsite
    public function run(): void
    {

        $campingGround = Category::where('name', 'Camping Ground')->firstOrFail();
        $glamping = Category::where('name', 'Glamping')->firstOrFail();
        $familyCamp = Category::where('name', 'Family Camp')->firstOrFail();

        $locations = [
            [
                'category_id' => $campingGround->id,
                'name' => 'Green Valley Camp',
                'description' => 'Tempat camping dengan suasana alam yang sejuk dan nyaman.',
                'address' => 'Purwakarta, Jawa Barat',
                'price_per_night' => 150000,
                'capacity' => 10,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => $glamping->id,
                'name' => 'Pine Forest Glamping',
                'description' => 'Tempat glamping dengan fasilitas menginap yang nyaman.',
                'address' => 'Lembang, Bandung',
                'price_per_night' => 350000,
                'capacity' => 8,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => $familyCamp->id,
                'name' => 'Family Nature Camp',
                'description' => 'Area camping yang cocok untuk kegiatan bersama keluarga.',
                'address' => 'Ciater, Subang',
                'price_per_night' => 250000,
                'capacity' => 12,
                'image' => null,
                'is_active' => true,
            ],
        ];

        foreach ($locations as $location) {
            Location::updateOrCreate(
                ['name' => $location['name']],
                $location
            );
        }
    }
}
