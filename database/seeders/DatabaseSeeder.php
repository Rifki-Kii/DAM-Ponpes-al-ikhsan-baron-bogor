<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin (akses penuh)
        User::firstOrCreate(
            ['username' => 'admindam'],
            [
                'name' => 'Admin DAM',
                'email' => 'admindam@dam.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // 2. Akun User (hanya lihat, download, upload)
        User::firstOrCreate(
            ['username' => 'userdam'],
            [
                'name' => 'User DAM',
                'email' => 'userdam@dam.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );
    }
}
