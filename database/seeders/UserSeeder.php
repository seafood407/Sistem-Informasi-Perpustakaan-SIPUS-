<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'nip_nis' => '123456',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        // Petugas Perpustakaan
        User::create([
            'name' => 'Petugas Perpus',
            'nip_nis' => '654321',
            'role' => 'petugas',
            'password' => Hash::make('password123'),
        ]);

        // Anggota
        User::create([
            'name' => 'Siswa Test',
            'nip_nis' => '112233',
            'role' => 'anggota',
            'password' => Hash::make('password123'),
        ]);
    }
}
