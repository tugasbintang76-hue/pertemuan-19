<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KeamananController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('lab-keamanan')->group(function () {
    Route::get('/', [KeamananController::class, 'index']);
    Route::post('/komentar', [KeamananController::class, 'simpanKomentar']);
});