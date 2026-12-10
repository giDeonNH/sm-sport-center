<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ReservasiController;
use Illuminate\Support\Facades\Route;

// Redirect halaman utama (/) ke halaman reservasi
Route::get('/', function () {
    return redirect()->route('reservasi.index');
});

// Route Khusus Tamu / Belum Login (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Route Khusus Pengguna Terautentikasi (Auth)
Route::middleware('auth')->group(function () {
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profil & Reset Password
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Reservasi (Pelanggan & Admin: lihat daftar, buat booking, batalkan)
    Route::put('/reservasi/{id}/cancel', [ReservasiController::class, 'cancel'])->name('reservasi.cancel');
    Route::resource('reservasi', ReservasiController::class)->only(['index', 'create', 'store']);

    // Modul Khusus Admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('reservasi', ReservasiController::class)->only(['edit', 'update', 'destroy']);
        Route::resource('lapangan', LapanganController::class)->except(['show']);
        Route::get('/admin/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/admin/laporan/kwitansi/{id}', [LaporanController::class, 'kwitansi'])->name('laporan.kwitansi');
    });
});