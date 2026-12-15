<?php

use App\Http\Controllers\Humas\KontenLandingController;
use Illuminate\Support\Facades\Route;

Route::get('/data-sekolah', [KontenLandingController::class, 'dataSekolah'])->name('sekolah.show');
Route::get('/dashboard', [KontenLandingController::class, 'dashboard'])->name('dashboard');
Route::get('/landing-preview', [KontenLandingController::class, 'previewLanding'])->name('landing-preview');

Route::prefix('prestasi')->name('prestasi.')->group(function (): void {
    Route::get('/', [KontenLandingController::class, 'prestasiIndex'])->name('index');
    Route::get('/tambah', [KontenLandingController::class, 'prestasiCreate'])->name('create');
    Route::post('/bulk', [KontenLandingController::class, 'prestasiBulk'])->name('bulk');
    Route::post('/', [KontenLandingController::class, 'prestasiStore'])->name('store');
    Route::get('/{prestasi}/edit', [KontenLandingController::class, 'prestasiEdit'])->name('edit');
    Route::get('/{prestasi}/foto', [KontenLandingController::class, 'prestasiFoto'])->name('foto');
    Route::put('/{prestasi}', [KontenLandingController::class, 'prestasiUpdate'])->name('update');
    Route::delete('/{prestasi}', [KontenLandingController::class, 'prestasiDestroy'])->name('destroy');
});

Route::prefix('guru')->name('guru.')->group(function (): void {
    Route::get('/', [KontenLandingController::class, 'guruIndex'])->name('index');
    Route::get('/tambah', [KontenLandingController::class, 'guruCreate'])->name('create');
    Route::post('/bulk', [KontenLandingController::class, 'guruBulk'])->name('bulk');
    Route::post('/', [KontenLandingController::class, 'guruStore'])->name('store');
    Route::get('/{profil}/edit', [KontenLandingController::class, 'guruEdit'])->name('edit');
    Route::patch('/{profil}/visibilitas', [KontenLandingController::class, 'guruVisibilitas'])->name('visibilitas');
    Route::put('/{profil}', [KontenLandingController::class, 'guruUpdate'])->name('update');
    Route::delete('/{profil}', [KontenLandingController::class, 'guruDestroy'])->name('destroy');
});
