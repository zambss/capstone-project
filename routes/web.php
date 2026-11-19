<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FcrController;
use App\Http\Controllers\KandangController;
use App\Http\Controllers\PenggunaanPakanController;
use App\Http\Controllers\ProduksiTelurController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RekapOperasionalController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Master & Transaksi Harian
Route::resource('kandang', KandangController::class)->except(['create', 'show', 'edit']);
Route::resource('pakan', PenggunaanPakanController::class)->except(['create', 'show', 'edit']);
Route::resource('telur', ProduksiTelurController::class)->except(['create', 'show', 'edit']);

// Perhitungan FCR & Rekap Operasional
Route::get('/fcr', [FcrController::class, 'index'])->name('fcr.index');
Route::get('/rekap', [RekapOperasionalController::class, 'index'])->name('rekap.index');

// Manajemen Pengguna & Profil Global
Route::patch('/pengguna/{pengguna}/toggle-status', [UserController::class, 'toggleStatus'])->name('pengguna.toggle-status');
Route::resource('pengguna', UserController::class)->except(['create', 'show', 'edit']);
Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');