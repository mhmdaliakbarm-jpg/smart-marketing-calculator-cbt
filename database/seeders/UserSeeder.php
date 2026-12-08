<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin: ID "admin", kata sandi "admin123" (ganti setelah login pertama)
        User::updateOrCreate(
            ['email' => 'admin'],
            ['name' => 'Admin', 'password' => Hash::make('admin123'), 'role' => 'admin']
        );

        // Pengguna contoh (kata sandi: password123)
        foreach ([
            ['Sari Wulandari', 'sari@example.com'],
            ['Rizky Pratama', '08123456789'],
        ] as [$name, $login]) {
            User::updateOrCreate(
                ['email' => $login],
                ['name' => $name, 'password' => Hash::make('password123'), 'role' => 'user']
            );
        }
    }
}
