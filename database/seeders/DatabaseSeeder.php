<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin default (jika belum ada)
        User::firstOrCreate(
            ['email' => 'admin@kasir.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // User terbatas: hanya dashboard dan transaksi
        User::firstOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'User Kasir',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ]
        );
    }
}
