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
Route::put('data-sekolah', [SekolahController::class, 'updateKepala'])->name('sekolah.update');
Route::put('visi-misi', [SekolahController::class, 'updateVisiMisi'])->name('visi-misi.update');
Route::get('/data-sekolah/berkas-sk', [SekolahController::class, 'skBerkasKepala'])->name('sekolah.berkas');

Route::prefix('pengumuman')->name('pengumuman.')->group(function (): void {
    Route::get('/', [PengumumanController::class, 'index'])->name('index');
    Route::get('/tambah', [PengumumanController::class, 'create'])->name('create');
    Route::post('/', [PengumumanController::class, 'store'])->name('store');
    Route::delete('/bulk/hapus', [PengumumanController::class, 'bulkDestroy'])->name('bulk.destroy');
    Route::get('/{pengumuman}/lampiran/{berkas}', [PengumumanController::class, 'lampiran'])->name('lampiran');
    Route::get('/{pengumuman}/edit', [PengumumanController::class, 'edit'])->name('edit');
    Route::put('/{pengumuman}', [PengumumanController::class, 'update'])->name('update');
    Route::delete('/{pengumuman}', [PengumumanController::class, 'destroy'])->name('destroy');
});

Route::get('/profil', [ProfilPendidikController::class, 'kepala'])->name('profil.index');
Route::get('/profile', [ProfilPendidikController::class, 'kepala'])->name('profil.edit');
Route::get('/profil/pasfoto', [ProfilPendidikController::class, 'pasfoto'])->name('profil.pasfoto');
