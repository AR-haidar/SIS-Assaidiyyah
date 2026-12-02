<?php

// routes/modules/keuangan/pembayaran.php
use App\Http\Controllers\Keuangan\DashboardController as KeuanganDashboardController;
use App\Http\Controllers\Keuangan\TagihanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('/dashboard', [KeuanganDashboardController::class, 'index'])->name('dashboard');
Route::get('/', [KeuanganDashboardController::class, 'index']);

Route::get('/pembayaran-siswa', [TagihanController::class, 'index'])->name('pembayaran.index');

Route::redirect('/pembayaran', '/keuangan/pembayaran-siswa');

Route::get('/tagihan', function (Request $request) {
    $request->session()->reflash(); // pesan "status" dari buatMassal ikut terbawa ke halaman rekap
    return redirect()->route('keuangan.pembayaran.index', $request->query());
})->name('tagihan.index');