<?php

use App\Http\Controllers\Humas\KontenLandingController;
use Illuminate\Support\Facades\Route;

Route::prefix('program')->name('program.')->group(function (): void {
    Route::get('/', [KontenLandingController::class, 'programIndex'])->name('index');
    Route::get('/tambah', [KontenLandingController::class, 'programCreate'])->name('create');
    Route::post('/', [KontenLandingController::class, 'programStore'])->name('store');
    Route::get('/{program}/edit', [KontenLandingController::class, 'programEdit'])->name('edit');
    Route::put('/{program}', [KontenLandingController::class, 'programUpdate'])->name('update');
    Route::delete('/{program}', [KontenLandingController::class, 'programDestroy'])->name('destroy');
    Route::post('/bulk', [KontenLandingController::class, 'programBulk'])->name('bulk');
});
