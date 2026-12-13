<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Kepala\RekapController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\SekolahController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'kepala'])->name('dashboard');
Route::get('/rekap-absensi', [RekapController::class, 'absensi'])->name('rekap_absensi.index');
Route::get('/data-sekolah', [SekolahController::class, 'showKepala'])->name('sekolah.show');
Route::put('data-sekolah', [SekolahController::class, 'updateKepala'])->name('sekolah.update');
Route::put('visi-misi', [SekolahController::class, 'updateVisiMisi'])->name('visi-misi.update');

Route::prefix('pengumuman')->name('pengumuman.')->group(function (): void {
    Route::get('/', [PengumumanController::class, 'index'])->name('index');
    Route::get('/tambah', [PengumumanController::class, 'create'])->name('create');
    Route::post('/', [PengumumanController::class, 'store'])->name('store');
    Route::delete('/bulk/hapus', [PengumumanController::class, 'bulkDestroy'])->name('bulk.destroy');
    Route::get('/{pengumuman}/edit', [PengumumanController::class, 'edit'])->name('edit');
    Route::put('/{pengumuman}', [PengumumanController::class, 'update'])->name('update');
    Route::delete('/{pengumuman}', [PengumumanController::class, 'destroy'])->name('destroy');
});
