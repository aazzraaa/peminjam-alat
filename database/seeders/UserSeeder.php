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
            'username' => 'admin',
            'password' => Hash::make('password'),
            'nama' => 'Administrator',
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        User::create([
            'username' => 'petugas',
            'password' => Hash::make('password'),
            'nama' => 'Petugas Laboratorium',
            'role' => 'petugas',
            'status' => 'aktif',
        ]);

        User::create([
            'username' => 'peminjam',
            'password' => Hash::make('password'),
            'nama' => 'Siswa Peminjam',
            'role' => 'peminjam',
            'status' => 'aktif',
        ]);
    }
}