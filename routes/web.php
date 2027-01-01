<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DataController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome'); // ganti ke nama view Blade utama BEASISWA-KU bila sudah ada
});

Route::get('/data', [DataController::class, 'index']);
Route::post('/daftar', [AuthController::class, 'daftar']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/login-admin', [AuthController::class, 'loginAdmin']);
Route::post('/logout', [AuthController::class, 'logout']);