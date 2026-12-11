<?php

use App\Http\Controllers\Keuangan\LaporanPembayaranController;
use Illuminate\Support\Facades\Route;

Route::get('/laporan/unduh', [LaporanPembayaranController::class, 'unduh'])->name('laporan.unduh');
