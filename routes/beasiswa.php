<?php

use App\Http\Controllers\BeasiswaController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::post('/beasiswa', [BeasiswaController::class, 'store']);
    Route::put('/beasiswa/{beasiswa}', [BeasiswaController::class, 'update']);
    Route::delete('/beasiswa/{beasiswa}', [BeasiswaController::class, 'destroy']);
});
