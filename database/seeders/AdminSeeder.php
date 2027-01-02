<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Seeder;
<<<<<<< HEAD
use Illuminate\Support\Facades\Hash;
=======
>>>>>>> 7456cc00937cf03bea695617238ff9de13696a41

class AdminSeeder extends Seeder
{
    public function run(): void
    {
<<<<<<< HEAD
        $password = config('beasiswa.admin_password') ?: 'AdminTelU2026!';
=======
        $password = config('beasiswa.admin_password');
>>>>>>> 7456cc00937cf03bea695617238ff9de13696a41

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
<<<<<<< HEAD
                    'password' => Hash::make($password),
=======
                    'password' => $password,
>>>>>>> 7456cc00937cf03bea695617238ff9de13696a41
                ]
            );
        }

        if (ActivityLog::count() === 0) {
            ActivityLog::catat('Sistem BEASISWA-KU siap digunakan.');
        }
    }
}