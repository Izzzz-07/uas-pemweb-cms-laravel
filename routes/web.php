<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\PenulisController;
use App\Http\Controllers\KategoriArtikelController;
use App\Http\Controllers\BlogController;

// Route Halaman Pengunjung (Tanpa Auth)
Route::get('/', [BlogController::class, 'index'])->name('blog.index');
Route::get('/artikel-detail/{id}', [BlogController::class, 'show'])->name('blog.show');

// Route resource untuk ketiga entitas (method show dihilangkan)
Route::resource('artikel', ArtikelController::class)->except(['show']);
Route::resource('penulis', PenulisController::class)->except(['show']);
Route::resource('kategori', KategoriArtikelController::class)->except(['show']);
