<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Membuat akun Admin Geely Jiwo Tangerang (aman dari duplikat email)
        User::firstOrCreate(
            ['email' => 'admin@geelyjiwo.com'],
            [
                'name' => 'Admin Geely',
                'password' => Hash::make('password123'),
            ]
        );

        // Panggil ProductSeeder untuk mengisi data awal lineup mobil
        $this->call([
            ProductSeeder::class,
        ]);
    }
}