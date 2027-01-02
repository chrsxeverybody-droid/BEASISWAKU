<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);

require __DIR__.'/auth.php';
require __DIR__.'/beasiswa.php';
require __DIR__.'/pendaftaran.php';
require __DIR__.'/admin.php';
