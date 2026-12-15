<?php

use App\Http\Controllers\ProfilPendidikController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', fn () => redirect()->route('operator.dashboard'));
Route::view('/data-siswa', 'operator.data-siswa')->name('siswa.index');
Route::view('/data-siswa/tambah', 'operator.tambah-siswa')->name('siswa.create');
Route::view('/data-sekolah', 'operator.data-sekolah')->name('sekolah.edit');
Route::view('/pengumuman', 'operator.pengumuman')->name('pengumuman.index');
Route::view('/pengumuman/tambah', 'operator.tambah-pengumuman')->name('pengumuman.create');
Route::get('/profil', [ProfilPendidikController::class, 'operator'])->name('profil.index');
Route::get('/profile', [ProfilPendidikController::class, 'operator'])->name('profil.edit');
Route::get('/profile/pasfoto', [ProfilPendidikController::class, 'pasfoto'])->name('profil.pasfoto');
