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
    Route::get('/{tagihan}', [PembayaranController::class, 'showTagihan'])->name('show');
    Route::put('/{tagihan}', [TagihanController::class, 'update'])->name('update');
    Route::delete('/{tagihan}', [TagihanController::class, 'destroy'])->name('destroy');
    Route::post('/{tagihan}/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
});

Route::prefix('pembayaran')->name('pembayaran.')->group(function (): void {
    Route::get('/pengaturan', [PembayaranController::class, 'pengaturanQris'])->name('pengaturan');
    Route::post('/pengaturan', [PembayaranController::class, 'simpanPengaturan'])->name('simpan-pengaturan');
    Route::get('/pengaturan-qris', fn () => redirect()->route('keuangan.pembayaran.pengaturan'))->name('pengaturan-qris');
    Route::post('/pengaturan-qris', [PembayaranController::class, 'simpanQris'])->name('simpan-qris');
    Route::post('/pengaturan-rekening', [PembayaranController::class, 'simpanRekening'])->name('simpan-rekening');
    Route::get('/qris', [PembayaranController::class, 'qris'])->name('qris');
    Route::get('/{pembayaran}', [PembayaranController::class, 'show'])->name('show');
    Route::post('/{pembayaran}/verifikasi', [PembayaranController::class, 'verifikasi'])->name('verifikasi');
    Route::get('/{pembayaran}/bukti', [PembayaranController::class, 'bukti'])->name('bukti');
    Route::get('/{pembayaran}/kwitansi', [PembayaranController::class, 'kwitansi'])->name('kwitansi');
});
