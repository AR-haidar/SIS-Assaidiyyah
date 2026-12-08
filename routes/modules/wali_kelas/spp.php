<?php

use App\Http\Controllers\WaliKelas\KeuanganSiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/keuangan-spp', [KeuanganSiswaController::class, 'index'])->name('keuangan.index');
