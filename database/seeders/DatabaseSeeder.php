<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // admin
        User::create([
            'nik' => '00000001',
            'name' => 'Admin Utama',
            'jabatan' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        // beberapa karyawan contoh
        User::create([
            'nik' => '32000001',
            'name' => 'Marcelinus Adrian',
            'jabatan' => 'Staff',
            'email' => 'marcel@example.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan'
        ]);

        User::factory()->count(8)->create(); // butuh factory user
    }
}
