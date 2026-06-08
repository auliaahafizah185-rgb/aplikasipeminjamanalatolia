<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('123456'),
            'role' => 'admin'
        ]);

        User::create([
            'nama' => 'Petugas',
            'username' => 'petugas',
            'password' => Hash::make('123456'),
            'role' => 'petugas'
        ]);

        User::create([
            'nama' => 'Aulia',
            'username' => 'aulia',
            'password' => Hash::make('123456'),
            'role' => 'peminjam'
        ]);
    }
}