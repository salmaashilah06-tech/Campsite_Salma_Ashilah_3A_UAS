<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Camping Ground',
                'description' => 'Area perkemahan untuk pengunjung.',
            ],
            [
                'name' => 'Glamping',
                'description' => 'Area camping dengan fasilitas lebih nyaman.',
            ],
            [
                'name' => 'Family Camp',
                'description' => 'Area camping untuk keluarga.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
