<?php

use Illuminate\Support\Facades\Route;

Route::prefix('presensi')->name('presensi.')->group(function (): void {
    Route::get('/siswa', fn () => redirect()->route('guru.dashboard'))->name('siswa.index');
    Route::get('/pegawai', fn () => redirect()->route('guru.rekap_absensi.index'))->name('pegawai.index');
});
