<?php

use App\Http\Controllers\PerpustakaanDigitalController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')
    ->prefix('perpustakaan-digital')
    ->name('publik.perpustakaan.')
    ->group(function (): void {
        Route::get('/', [PerpustakaanDigitalController::class, 'index'])->name('index');
        Route::get('/buku/{buku}', [PerpustakaanDigitalController::class, 'detail'])->name('buku.detail');
        Route::get('/buku/{buku}/baca', [PerpustakaanDigitalController::class, 'baca'])->name('buku.baca');
        Route::get('/buku/{buku}/naskah', [PerpustakaanDigitalController::class, 'naskah'])->name('buku.naskah');
        Route::get('/buku/{buku}/naskah-epub', [PerpustakaanDigitalController::class, 'naskahEpub'])->name('buku.naskah-epub');
        Route::get('/buku/{buku}/sampul', [PerpustakaanDigitalController::class, 'sampul'])->name('buku.sampul');
    });
