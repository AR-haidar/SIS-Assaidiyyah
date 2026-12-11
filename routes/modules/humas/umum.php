<?php

// routes/modules/humas/umum.php
use App\Http\Controllers\Humas\KontenLandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KontenLandingController::class, 'dashboard'])->name('dashboard');
