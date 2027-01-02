<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('beasiswa.admin_password') ?: 'AdminTelU2026!';

        $admins = [
            ['nama' => 'Kaka Christiano Andromeda', 'nim' => '108052500081'],
            ['nama' => 'Muhammad Kurnia Sandy', 'nim' => '108052500043'],
            ['nama' => 'Sheilia Naraziza Margaretha', 'nim' => '108052500013'],
            ['nama' => 'Windha Nur Khasanah', 'nim' => '108052500143'],
        ];

        foreach ($admins as $admin) {
            User::updateOrCreate(
                ['nim' => $admin['nim'], 'role' => 'admin'],
                [
                    'nama' => $admin['nama'],
                    'prodi' => null,
                    'password' => Hash::make($password),
                ]
            );
        }

        if (ActivityLog::count() === 0) {
            ActivityLog::catat('Sistem BEASISWA-KU siap digunakan.');
        }
    }
}