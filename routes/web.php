<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BaganController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\TimController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/jadwal');

Route::get('/jadwal', JadwalController::class)->name('jadwal');
Route::get('/bagan', BaganController::class)->name('bagan');
Route::get('/tim', [TimController::class, 'index'])->name('tim.index');

// halaman lama (klasemen), tetap ada
Route::get('/dashboard', DashboardController::class)->name('dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});