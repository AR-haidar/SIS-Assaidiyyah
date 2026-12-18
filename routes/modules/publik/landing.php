<?php

use App\Http\Controllers\Publik\BerandaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('publik.beranda');
Route::get('/foto-madrasah/{jenis}/{id}', [BerandaController::class, 'foto'])
    ->whereIn('jenis', ['gedung', 'beranda', 'banner', 'program', 'guru', 'prestasi', 'buku'])
    ->whereNumber('id')
    ->name('publik.foto');
