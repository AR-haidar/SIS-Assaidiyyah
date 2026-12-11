<?php

// routes/modules/kepala/rekap_pembayaran.php
use App\Http\Controllers\Keuangan\RekapPembayaranKepalaController;
use Illuminate\Support\Facades\Route;

Route::get('/rekap-pembayaran', [RekapPembayaranKepalaController::class, 'index'])->name('rekap_pembayaran.index');
Route::get('/rekap-pembayaran/pdf', [RekapPembayaranKepalaController::class, 'pdf'])->name('rekap-pembayaran.pdf');
