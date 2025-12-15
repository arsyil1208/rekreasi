<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Buat user admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('12345678'),
            'role' => 'admin',
        ]);

        // Buat user staff
        User::create([
            'name' => 'Staff Gaming',
            'email' => 'staff@gmail.com',
            'password' => bcrypt('12345678'),
            'role' => 'staff',
        ]);

        // Buat user biasa
        User::create([
            'name' => 'Test User',
            'email' => 'test@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);
    }
}
