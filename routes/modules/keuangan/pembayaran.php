<?php

use App\Http\Controllers\Keuangan\TagihanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/pembayaran-siswa', [TagihanController::class, 'index'])->name('pembayaran.index');

Route::get('/pembayaran', [TagihanController::class, 'index']);

Route::get('/tagihan', function (Request $request) {
    return redirect()->route('keuangan.pembayaran.index', $request->query());
})->name('tagihan.index');
