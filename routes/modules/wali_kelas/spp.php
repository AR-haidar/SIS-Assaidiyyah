<?php

use App\Http\Controllers\Keuangan\SppWaliKelasController;
use Illuminate\Support\Facades\Route;

Route::get('/keuangan-spp', [SppWaliKelasController::class, 'index'])->name('spp.index');
