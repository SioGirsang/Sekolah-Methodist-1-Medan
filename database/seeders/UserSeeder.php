<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@satgas.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Satgas
        User::create([
            'name' => 'Petugas Satgas',
            'email' => 'satgas@satgas.com',
            'password' => Hash::make('satgas123'),
            'role' => 'satgas',
        ]);
    }
}
