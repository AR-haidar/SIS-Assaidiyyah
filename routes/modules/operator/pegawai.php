<?php

use App\Http\Controllers\Operator\ImportDataController;
use App\Http\Controllers\Operator\PegawaiController;
use Illuminate\Support\Facades\Route;

Route::post('pegawai/import', [ImportDataController::class, 'imporGtk'])
    ->name('pegawai.import');

Route::get('pegawai/import/template', [ImportDataController::class, 'templateGtk'])
    ->name('pegawai.import.template');

Route::resource('pegawai', PegawaiController::class)
    ->except(['show']);

// Alias URL utama Data Pegawai
Route::get('data-pegawai', [PegawaiController::class, 'index'])->name('data-pegawai.index');
Route::get('data-pegawai/tambah', [PegawaiController::class, 'create'])->name('data-pegawai.create');
Route::get('data-pegawai/{pegawai}/edit', [PegawaiController::class, 'edit'])->name('data-pegawai.edit');

// Redirect kompatibilitas jika ada link lama /operator/data-guru
Route::redirect('data-guru', '/operator/data-pegawai');
Route::redirect('data-guru/tambah', '/operator/data-pegawai/tambah');
