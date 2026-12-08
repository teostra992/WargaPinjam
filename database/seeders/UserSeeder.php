<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin / Pengurus Lingkungan
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'nama' => 'Admin Pengurus RT/RW',
                'alamat' => 'Komplek Perumahan Asri Blok A1 No. 5, RT 05 RW 02',
                'email' => 'admin@example.com',
                'image' => 'profil-pic/default.jpg',
                'password' => Hash::make('password'),
                'role_id' => 1,
                'is_active' => 1,
            ]
        );

        // Warga / Member 1
        User::firstOrCreate(
            ['email' => 'warga@example.com'],
            [
                'nama' => 'Budi Santoso',
                'alamat' => 'Jl. Kenanga No. 12 RT 05 RW 02',
                'email' => 'warga@example.com',
                'image' => 'profil-pic/default.jpg',
                'password' => Hash::make('password'),
                'role_id' => 2,
                'is_active' => 1,
            ]
        );

        // Warga / Member 2
        User::firstOrCreate(
            ['email' => 'siti@example.com'],
            [
                'nama' => 'Siti Aminah',
                'alamat' => 'Jl. Melati No. 8 RT 05 RW 02',
                'email' => 'siti@example.com',
                'image' => 'profil-pic/default.jpg',
                'password' => Hash::make('password'),
                'role_id' => 2,
                'is_active' => 1,
            ]
        );
    }
}
