<?php

use App\Http\Controllers\Operator\ImportDataController;
use App\Http\Controllers\Operator\PegawaiController;
use Illuminate\Support\Facades\Route;

// Impor & Export Pegawai
Route::post('pegawai/import', [ImportDataController::class, 'imporGtk'])
    ->name('pegawai.import');
Route::get('pegawai/import/template', [ImportDataController::class, 'templateGtk'])
    ->name('pegawai.import.template');
Route::get('pegawai/export', [PegawaiController::class, 'export'])
    ->name('pegawai.export');

// Halaman Arsip & Aksi Satuan Terarsip
Route::get('pegawai/arsip', [PegawaiController::class, 'arsip'])
    ->name('pegawai.arsip');
Route::post('pegawai/{pegawaiId}/pulihkan', [PegawaiController::class, 'restore'])
    ->whereNumber('pegawaiId')
    ->name('pegawai.restore');
Route::delete('pegawai/{pegawaiId}/hapus-permanen', [PegawaiController::class, 'forceDestroy'])
    ->whereNumber('pegawaiId')
    ->name('pegawai.force-destroy');

// Aksi Massal (Bulk Actions)
Route::delete('pegawai/bulk/arsipkan', [PegawaiController::class, 'bulkDestroy'])
    ->name('pegawai.bulk.destroy');
Route::post('pegawai/bulk/pulihkan', [PegawaiController::class, 'bulkRestore'])
    ->name('pegawai.bulk.restore');
Route::delete('pegawai/bulk/hapus-permanen', [PegawaiController::class, 'bulkForceDestroy'])
    ->name('pegawai.bulk.force-destroy');

Route::resource('pegawai', PegawaiController::class)
    ->except(['show']);

// Alias URL Data Pegawai
Route::get('data-pegawai', [PegawaiController::class, 'index'])->name('data-pegawai.index');
Route::get('data-pegawai/arsip', [PegawaiController::class, 'arsip'])->name('data-pegawai.arsip');
Route::get('data-pegawai/tambah', [PegawaiController::class, 'create'])->name('data-pegawai.create');
Route::get('data-pegawai/{pegawai}/edit', [PegawaiController::class, 'edit'])->name('data-pegawai.edit');

// Kompatibilitas URL lama
Route::redirect('data-guru', '/operator/data-pegawai');
Route::redirect('data-guru/tambah', '/operator/data-pegawai/tambah');
