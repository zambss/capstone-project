<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FcrController;
use App\Http\Controllers\KandangController;
use App\Http\Controllers\ManajemenPenggunaController;
use App\Http\Controllers\PenggunaanPakanController;
use App\Http\Controllers\ProduksiTelurController;
use App\Http\Controllers\RekapOperasionalController;
use Illuminate\Support\Facades\Route;

// Halaman Login (Tamu)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// Halaman Operasional (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Master & Transaksi Harian
    Route::resource('kandang', KandangController::class)->except(['create', 'show', 'edit']);
    Route::resource('pakan', PenggunaanPakanController::class)->except(['create', 'show', 'edit']);
    Route::resource('telur', ProduksiTelurController::class)->except(['create', 'show', 'edit']);

    // Perhitungan FCR
    Route::get('/fcr', [FcrController::class, 'index'])->name('fcr.index');

    // Rekap Operasional
    Route::prefix('rekap-operasional')->name('rekap.')->group(function () {
        Route::get('/', [RekapOperasionalController::class, 'index'])->name('index');
        Route::get('/data', [RekapOperasionalController::class, 'data'])->name('data');
    });

    // Manajemen Pengguna
    Route::prefix('manajemen-pengguna')->name('pengguna.')->group(function () {
        Route::get('/', [ManajemenPenggunaController::class, 'index'])->name('index');
        Route::get('/data', [ManajemenPenggunaController::class, 'data'])->name('data');
        Route::post('/', [ManajemenPenggunaController::class, 'store'])->name('store');
        Route::put('/{user}', [ManajemenPenggunaController::class, 'update'])->name('update');
        Route::patch('/{user}/toggle-status', [ManajemenPenggunaController::class, 'toggleStatus'])->name('toggle');
        Route::delete('/{user}', [ManajemenPenggunaController::class, 'destroy'])->name('destroy');
    });

    // Endpoint terintegrasi untuk pop-up Pengaturan Profil (Topbar kanan atas & Sidebar kiri)
    Route::put('/profil-operator', [ManajemenPenggunaController::class, 'updateProfile'])->name('profil.update');
});