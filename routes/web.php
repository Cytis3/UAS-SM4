<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('login');
});

// ─── Autentikasi ──────────────────────────────────────────────
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// ─── Rute Terproteksi (harus login) ─────────────────────────
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ─── Modul Pelanggan ──────────────────────────────────────
    Route::resource('pelanggan', PelangganController::class);

    // ─── Modul Pesanan ────────────────────────────────────────
    Route::resource('pesanan', PesananController::class);

    // ─── Modul Transaksi ──────────────────────────────────────
    Route::resource('transaksi', TransaksiController::class);
});
