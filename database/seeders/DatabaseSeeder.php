<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);

        User::create([
            'nama' => 'Petugas',
            'username' => 'petugas',
            'password' => Hash::make('123456'),
            'role' => 'petugas',
        ]);

        User::create([
            'nama' => 'Peminjam',
            'username' => 'peminjam',
            'password' => Hash::make('123456'),
            'role' => 'peminjam',
        ]);
    }
}