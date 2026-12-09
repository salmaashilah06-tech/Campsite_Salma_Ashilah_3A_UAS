<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    // Membuat akun admin
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@campsite.com'],
            [
                'name' => 'Admin Campsite',
                'password' => 'admin12345',
                'role' => 'admin',
            ]
        );
    }
}
