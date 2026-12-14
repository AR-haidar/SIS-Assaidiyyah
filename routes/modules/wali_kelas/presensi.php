<?php

use App\Http\Controllers\Presensi\PresensiSiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/presensi-absensi', [PresensiSiswaController::class, 'rekapWaliKelas'])
    ->name('presensi-absensi.index');

Route::get('/presensi/siswa', fn () => redirect()->route('wali_kelas.presensi.index'))
    ->name('presensi.siswa.index');
