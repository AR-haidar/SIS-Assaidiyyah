<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\Presensi\PresensiSiswaController;
use App\Http\Controllers\Siswa\ProfilController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'siswa'])->name('dashboard');
Route::get('/data-diri', [ProfilController::class, 'show'])->name('profil.show');
Route::get('/data-diri/pasfoto', [ProfilController::class, 'pasfoto'])->name('profil.pasfoto');
Route::post('/data-diri/orang-tua', [ProfilController::class, 'ajukanPerubahanOrangTua'])->name('profil.orang-tua.store');
Route::post('/data-diri/ajukan', [ProfilController::class, 'ajukanPerubahan'])->name('permohonan.store');
Route::get('/absensi', [PresensiSiswaController::class, 'riwayatSiswa'])->name('absensi.index');
Route::get('/pengumuman/{pengumuman}/lampiran/{berkas}', [PengumumanController::class, 'lampiranSiswa'])
    ->name('pengumuman.lampiran');
