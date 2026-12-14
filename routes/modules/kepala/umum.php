<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Kepala\RekapController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\ProfilPendidikController;
use App\Http\Controllers\SekolahController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'kepala'])->name('dashboard');
Route::get('/rekap-absensi', [RekapController::class, 'absensi'])->name('rekap_absensi.index');
Route::get('/rekap-absensi/pdf', [RekapController::class, 'absensiPdf'])->name('rekap_absensi.pdf');
Route::get('/data-sekolah', [SekolahController::class, 'showKepala'])->name('sekolah.show');
Route::get('/data-sekolah/berkas-sk', [SekolahController::class, 'skBerkasKepala'])->name('sekolah.berkas');
Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
Route::get('/pengumuman/{pengumuman}/lampiran/{berkas}', [PengumumanController::class, 'lampiran'])->name('pengumuman.lampiran');
Route::get('/pengumuman/{pengumuman}/edit', [PengumumanController::class, 'edit'])->name('pengumuman.edit');
Route::put('/pengumuman/{pengumuman}', [PengumumanController::class, 'update'])->name('pengumuman.update');
Route::delete('/pengumuman/{pengumuman}', [PengumumanController::class, 'destroy'])->name('pengumuman.destroy');
Route::get('/profil', [ProfilPendidikController::class, 'kepala'])->name('profil.index');
Route::get('/profil/pasfoto', [ProfilPendidikController::class, 'pasfoto'])->name('profil.pasfoto');
