<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/jadwal', [PageController::class, 'jadwal'])->name('jadwal');
Route::get('/tim', [PageController::class, 'tim'])->name('tim');
Route::get('/berita', [PageController::class, 'berita'])->name('berita');

// Route HALAMAN DETAIL BERITA
Route::get('/berita/{id}', [PageController::class, 'beritaDetail'])->name('berita.detail');
