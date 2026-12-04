<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Super Admin
        User::updateOrCreate(
            ['email' => 'superadmin@futsal.com'],
            [
                'name' => 'Super Admin Futsal',
                'password' => Hash::make('superadmin123'),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );

        // 2. Akun Staff Operasional (Aktif)
        User::updateOrCreate(
            ['email' => 'staff@futsal.com'],
            [
                'name' => 'Staff Lapangan 1',
                'password' => Hash::make('staff123'),
                'role' => 'staff',
                'is_active' => true,
            ]
        );

        // 3. Akun Staff Nonaktif (Untuk simulasi pengujian blokir akses)
        User::updateOrCreate(
            ['email' => 'nonaktif@futsal.com'],
            [
                'name' => 'Staff Nonaktif',
                'password' => Hash::make('staff123'),
                'role' => 'staff',
                'is_active' => false,
            ]
        );
    }
}