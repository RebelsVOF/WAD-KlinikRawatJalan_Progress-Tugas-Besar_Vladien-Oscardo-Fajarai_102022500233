<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RuangPoliklinikController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('poliklinik.index'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('poliklinik', RuangPoliklinikController::class)
        ->parameters(['poliklinik' => 'ruang'])
        ->except(['create', 'show']);
});