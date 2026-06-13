<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\PenulisController;
use App\Http\Controllers\KategoriArtikelController;

Route::get('/', function () {
    return redirect()->route('artikel.index');
});

// Route resource untuk ketiga entitas (method show dihilangkan)
Route::resource('artikel', ArtikelController::class)->except(['show']);
Route::resource('penulis', PenulisController::class)->except(['show']);
Route::resource('kategori', KategoriArtikelController::class)->except(['show']);
