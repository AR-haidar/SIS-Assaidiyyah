<?php

use App\Http\Controllers\Keuangan\RekapAbsensiGuruController;
use Illuminate\Support\Facades\Route;

Route::get('/rekap-absensi-guru', [RekapAbsensiGuruController::class, 'index'])->name('rekap_absensi_guru.index');
