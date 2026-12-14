<?php

use App\Http\Controllers\Operator\PesanKontakController;
use Illuminate\Support\Facades\Route;

Route::get('pesan-kontak', [PesanKontakController::class, 'index'])
    ->name('pesan-kontak.index');

Route::delete('pesan-kontak/{pesanKontak}', [PesanKontakController::class, 'destroy'])
    ->name('pesan-kontak.destroy');
