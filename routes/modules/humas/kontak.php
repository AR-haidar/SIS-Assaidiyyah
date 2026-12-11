<?php

use App\Http\Controllers\Humas\KontenLandingController;
use Illuminate\Support\Facades\Route;

Route::get('/kontak', [KontenLandingController::class, 'kontakEdit'])->name('kontak.edit');
Route::put('/kontak', [KontenLandingController::class, 'kontakUpdate'])->name('kontak.update');
