<?php

use App\Http\Controllers\Siswa\TagihanSiswaController;
use App\Models\Referensi;
use Illuminate\Support\Facades\Route;

Route::prefix('tagihan')->name('tagihan.')->group(function (): void {
    Route::get('/', [TagihanSiswaController::class, 'index'])->name('index');
    Route::get('/qris-sekolah', [TagihanSiswaController::class, 'qris'])->name('qris');
    Route::get('/{tagihan}', [TagihanSiswaController::class, 'show'])->name('show');
    Route::get('/{tagihan}/pembayaran', [TagihanSiswaController::class, 'metodePembayaran'])->name('pembayaran');
    Route::post('/{tagihan}/pembayaran/{metode}', [TagihanSiswaController::class, 'ajukanPembayaran'])
        ->whereIn('metode', Referensi::METODE_PEMBAYARAN_SISWA)->name('konfirmasi-pembayaran');
    Route::get('/{tagihan}/bukti/{pembayaran}', [TagihanSiswaController::class, 'bukti'])
        ->whereNumber('pembayaran')->name('bukti');
    Route::get('/{tagihan}/kwitansi', [TagihanSiswaController::class, 'kwitansi'])->name('kwitansi');
    Route::post('/{tagihan}/ajukan-pembayaran', [TagihanSiswaController::class, 'ajukanPembayaran'])->name('ajukan-pembayaran');
});

Route::get('/tagihan-spp', [TagihanSiswaController::class, 'index']);
