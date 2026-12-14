<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/pengumuman', function (Request $request) {
    return redirect(route('pustakawan.dashboard', [
        'pengumuman_q' => $request->query('q'),
        'pengumuman_kategori' => $request->query('kategori'),
        'pengumuman_halaman' => $request->query('page'),
    ]).'#pengumuman');
})->name('pengumuman.index');
