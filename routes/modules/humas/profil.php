<?php

use App\Http\Controllers\Humas\KontenLandingController;
use Illuminate\Support\Facades\Route;

Route::get('/profil', [KontenLandingController::class, 'profilEdit'])->name('profil.edit');
Route::put('/profil', [KontenLandingController::class, 'profilUpdate'])->name('profil.update');
