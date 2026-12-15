<?php

use App\Http\Controllers\Keuangan\TagihanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/pembayaran-siswa', [TagihanController::class, 'index'])->name('pembayaran.index');
Route::get('/pembayaran-siswa/{tagihan}/pilih-metode', [TagihanController::class, 'pilihMetodePembayaran'])->name('pembayaran.pilih-metode');
Route::get('/pembayaran-siswa/{tagihan}/metode/{metode}', [TagihanController::class, 'metodePembayaran'])
    ->where('metode', 'tunai|qris')->name('pembayaran.metode');

Route::get('/pembayaran', [TagihanController::class, 'index']);

Route::get('/tagihan', function (Request $request) {
    return redirect()->route('keuangan.pembayaran.index', $request->query());
})->name('tagihan.index');
