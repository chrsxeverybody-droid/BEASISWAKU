<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DataController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome'); // ganti ke nama view Blade utama BEASISWA-KU bila sudah ada
});

<<<<<<< HEAD
require __DIR__.'/auth.php';
=======
Route::get('/data', [DataController::class, 'index']);
Route::post('/daftar', [AuthController::class, 'daftar']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/login-admin', [AuthController::class, 'loginAdmin']);
Route::post('/logout', [AuthController::class, 'logout']);
>>>>>>> 7456cc00937cf03bea695617238ff9de13696a41
