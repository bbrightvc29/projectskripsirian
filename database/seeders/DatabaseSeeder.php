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
        // 1. Akun Admin
        User::create([
            'name' => 'Admin Batam 1 Hotel',
            'email' => 'admin@batam1hotel.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone_number' => '08111111111'
        ]);

        // 2. Admin Kedua
        User::create([
            'name' => 'Admin Rian',
            'email' => 'rian@gmail.com',
            'password' => Hash::make('aliyan12'),
            'role' => 'admin',
            'phone_number' => '08555555555'
        ]);

        // 2. Membuat Akun Tamu
        User::create([
            'name' => 'Tamu Uji Coba',
            'email' => 'tamu@gmail.com',
            'password' => Hash::make('password123'), // Passwordnya: password123
            'role' => 'tamu',
            'phone_number' => '08222222222'
        ]);
    }
}
