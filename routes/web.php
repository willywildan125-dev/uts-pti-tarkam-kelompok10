<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BaganController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TimController;
use App\Http\Controllers\TimSayaController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', BerandaController::class)->name('beranda');
Route::get('/beranda', BerandaController::class);

// Halaman publik (User view-only & umum)
Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal');
Route::get('/bagan', [BaganController::class, 'index'])->name('bagan');
Route::get('/tim', [TimController::class, 'index'])->name('tim.index');
Route::get('/tim/{tim}', [TimController::class, 'show'])->name('tim.show');

// Autentikasi manual
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Menu khusus Manajemen Tim
Route::middleware(['auth', 'role:manager'])->prefix('tim-saya')->name('tim-saya.')->group(function () {
    Route::get('/', [TimSayaController::class, 'index'])->name('index');

    Route::post('/pemain', [TimSayaController::class, 'storePemain'])->name('pemain.store');
    Route::put('/pemain/{pemain}', [TimSayaController::class, 'updatePemain'])->name('pemain.update');
    Route::delete('/pemain/{pemain}', [TimSayaController::class, 'destroyPemain'])->name('pemain.destroy');

    Route::post('/staff', [TimSayaController::class, 'storeStaff'])->name('staff.store');
    Route::put('/staff/{staff}', [TimSayaController::class, 'updateStaff'])->name('staff.update');
    Route::delete('/staff/{staff}', [TimSayaController::class, 'destroyStaff'])->name('staff.destroy');
});

// Menu khusus Operator
Route::middleware(['auth', 'role:operator'])->group(function () {
    Route::post('/tim', [TimController::class, 'store'])->name('tim.store');
    Route::put('/tim/{tim}', [TimController::class, 'update'])->name('tim.update');
    Route::delete('/tim/{tim}', [TimController::class, 'destroy'])->name('tim.destroy');
    Route::patch('/pemain/{pemain}/sanksi', [TimController::class, 'updateSanksi'])->name('pemain.sanksi');

    Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
    Route::put('/jadwal/{game}', [JadwalController::class, 'update'])->name('jadwal.update');
    Route::delete('/jadwal/{game}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');

    Route::post('/bagan/generate', [BaganController::class, 'generate'])->name('bagan.generate');
    Route::put('/bagan/{game}/skor', [BaganController::class, 'updateSkor'])->name('bagan.skor');

    Route::get('/role', [RoleController::class, 'index'])->name('role.index');
    Route::post('/role', [RoleController::class, 'store'])->name('role.store');
    Route::put('/role/{user}', [RoleController::class, 'update'])->name('role.update');
    Route::delete('/role/{user}', [RoleController::class, 'destroy'])->name('role.destroy');
});
