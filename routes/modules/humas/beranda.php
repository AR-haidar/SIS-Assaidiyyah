<?php

use App\Http\Controllers\Humas\KontenLandingController;
use Illuminate\Support\Facades\Route;

Route::get('/beranda', [KontenLandingController::class, 'berandaEdit'])->name('beranda.edit');
Route::put('/beranda', [KontenLandingController::class, 'berandaUpdate'])->name('beranda.update');
