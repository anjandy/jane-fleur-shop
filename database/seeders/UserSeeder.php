<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun khusus Admin Utama
        User::create([
            'name' => 'Admin Jane Fleur',
            'email' => 'admin@jane.com',
            'phone' => '08123456789',
            'password' => Hash::make('admin123'), // password login: admin123
            'role' => 'admin',
        ]);

        // 2. Akun contoh pembeli/user biasa
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'phone' => '08987654321',
            'password' => Hash::make('user123'), // password login: user123
            'role' => 'customer',
        ]);
    }
}