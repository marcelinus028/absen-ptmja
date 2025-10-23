<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@absensi.test'],
            [
                'nik' => '1001',
                'name' => 'Admin Utama',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Karyawan 1
        User::updateOrCreate(
            ['email' => 'user1@absensi.test'],
            [
                'nik' => '2001',
                'name' => 'Karyawan 1',
                'password' => Hash::make('user123'),
                'role' => 'karyawan',
            ]
        );

        // Karyawan 2
        User::updateOrCreate(
            ['email' => 'user2@absensi.test'],
            [
                'nik' => '2002',
                'name' => 'Karyawan 2',
                'password' => Hash::make('user123'),
                'role' => 'karyawan',
            ]
        );
    }
}
