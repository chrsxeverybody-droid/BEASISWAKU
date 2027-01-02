<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use App\Models\ActivityLog;
=======
>>>>>>> 7456cc00937cf03bea695617238ff9de13696a41
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function daftar(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nim' => ['required', 'string', 'max:30'],
            'prodi' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:4'],
        ]);

        $exists = User::where('nim', $data['nim'])
            ->where('role', 'mahasiswa')
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'NIM sudah terdaftar! Silakan login melalui tab Masuk.',
            ], 422);
        }

        $user = User::create([
<<<<<<< HEAD
            'nama' => $data['nama'],
            'nim' => $data['nim'],
=======
            'nama' => trim($data['nama']),
            'nim' => trim($data['nim']),
>>>>>>> 7456cc00937cf03bea695617238ff9de13696a41
            'prodi' => $data['prodi'],
            'password' => $data['password'],
            'role' => 'mahasiswa',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

<<<<<<< HEAD
        ActivityLog::catat("Mahasiswa baru terdaftar: {$user->nama} ({$user->nim}).");

=======
>>>>>>> 7456cc00937cf03bea695617238ff9de13696a41
        return response()->json(['user' => $user], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

<<<<<<< HEAD
        $identifier = mb_strtolower(trim($data['identifier']));

        $user = User::where('role', 'mahasiswa')
            ->where(function ($q) use ($identifier) {
                $q->whereRaw('LOWER(nim) = ?', [$identifier])
                    ->orWhereRaw('LOWER(nama) = ?', [$identifier]);
            })
            ->first();

        if (! $user) {
=======
        $id = mb_strtolower(trim($data['identifier']));

        $user = User::where('role', 'mahasiswa')
            ->where(function ($q) use ($id) {
                $q->whereRaw('LOWER(nim) = ?', [$id])
                    ->orWhereRaw('LOWER(nama) = ?', [$id]);
            })
            ->first();

        if (!$user) {
>>>>>>> 7456cc00937cf03bea695617238ff9de13696a41
            return response()->json([
                'message' => 'NAMA/NIM belum terdaftar! Silakan daftar akun terlebih dahulu.',
            ], 401);
        }

<<<<<<< HEAD
        if (! Hash::check($data['password'], $user->password)) {
=======
        if (!Hash::check($data['password'], $user->password)) {
>>>>>>> 7456cc00937cf03bea695617238ff9de13696a41
            return response()->json([
                'message' => 'Password yang Anda masukkan salah!',
            ], 401);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json(['user' => $user]);
    }

    public function loginAdmin(Request $request)
    {
        $lockKey = 'admin_lock_' . $request->ip();
        $failKey = 'admin_fail_' . $request->ip();

        $lockUntil = Cache::get($lockKey);
        if ($lockUntil && now()->timestamp < $lockUntil) {
            $sec = max(1, $lockUntil - now()->timestamp);
            return response()->json([
                'message' => "Terlalu banyak percobaan gagal. Silakan tunggu {$sec} detik.",
            ], 429);
        }

        $data = $request->validate([
            'nama' => ['required', 'string'],
            'nim' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $admin = User::where('role', 'admin')
            ->where('nim', trim($data['nim']))
            ->whereRaw('LOWER(nama) = ?', [mb_strtolower(trim($data['nama']))])
            ->first();

<<<<<<< HEAD
        $registerFailure = function (string $message) use ($failKey, $lockKey) {
            $fails = (int) Cache::get($failKey, 0) + 1;
            if ($fails >= 3) {
                Cache::put($lockKey, now()->addSeconds(15)->timestamp, 20);
                Cache::forget($failKey);
            } else {
                Cache::put($failKey, $fails, 300);
            }

            return response()->json(['message' => $message], 401);
        };

        if (! $admin) {
            return $registerFailure('Nama atau NIM Admin tidak terverifikasi!');
        }

        if (! Hash::check($data['password'], $admin->password)) {
            return $registerFailure('Password Admin yang Anda masukkan salah!');
=======
        if (!$admin) {
            $fails = (int) Cache::get($failKey, 0) + 1;
            if ($fails >= 3) {
                Cache::put($lockKey, now()->timestamp + 15, 15);
                Cache::forget($failKey);
            } else {
                Cache::put($failKey, $fails, 60);
            }

            return response()->json([
                'message' => 'Nama atau NIM Admin tidak terverifikasi!',
            ], 401);
        }

        if (!Hash::check($data['password'], $admin->password)) {
            $fails = (int) Cache::get($failKey, 0) + 1;
            if ($fails >= 3) {
                Cache::put($lockKey, now()->timestamp + 15, 15);
                Cache::forget($failKey);
            } else {
                Cache::put($failKey, $fails, 60);
            }

            return response()->json([
                'message' => 'Password Admin yang Anda masukkan salah!',
            ], 401);
>>>>>>> 7456cc00937cf03bea695617238ff9de13696a41
        }

        Cache::forget($failKey);
        Cache::forget($lockKey);

        Auth::login($admin);
        $request->session()->regenerate();

        return response()->json(['user' => $admin]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['ok' => true]);
    }
}