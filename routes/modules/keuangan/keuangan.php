<?php

use App\Http\Controllers\Keuangan\JenisTagihanController;
use App\Http\Controllers\Keuangan\PembayaranController;
use App\Http\Controllers\Keuangan\TagihanController;
use Illuminate\Support\Facades\Route;

Route::prefix('jenis-tagihan')->name('jenis-tagihan.')->group(function (): void {
    Route::get('/', [JenisTagihanController::class, 'index'])->name('index');
    Route::post('/', [JenisTagihanController::class, 'store'])->name('store');
    Route::put('/{jenisTagihan}', [JenisTagihanController::class, 'update'])->name('update');
    Route::delete('/{jenisTagihan}', [JenisTagihanController::class, 'destroy'])->name('destroy');
});

Route::prefix('tagihan')->name('tagihan.')->group(function (): void {
    Route::get('/tambah', [TagihanController::class, 'create'])->name('create');
    Route::post('/massal', [TagihanController::class, 'buatMassal'])->name('massal');
    Route::post('/{tagihan}/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
});

Route::prefix('pembayaran')->name('pembayaran.')->group(function (): void {
    Route::get('/pengaturan-qris', [PembayaranController::class, 'pengaturanQris'])->name('pengaturan-qris');
    Route::post('/pengaturan-qris', [PembayaranController::class, 'simpanQris'])->name('simpan-qris');
    Route::get('/qris', [PembayaranController::class, 'qris'])->name('qris');
    Route::get('/{pembayaran}', [PembayaranController::class, 'show'])->name('show');
    Route::post('/{pembayaran}/verifikasi', [PembayaranController::class, 'verifikasi'])->name('verifikasi');
    Route::get('/{pembayaran}/bukti', [PembayaranController::class, 'bukti'])->name('bukti');
});
