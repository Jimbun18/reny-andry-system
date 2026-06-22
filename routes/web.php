<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ArticleController;

// Halaman Landing Page Utama (Terkoneksi ke CMS)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Form Reservasi (Yang sudah kita buat sebelumnya)
Route::get('/reservasi', function () {
    return view('reservasi'); 
})->name('reservasi.form');
Route::post('/reservasi', [ReservationController::class, 'store'])->name('reservasi.store');

// Rute untuk Blog
Route::get('/blog', [ArticleController::class, 'index'])->name('blog.index');
Route::get('/blog/{id}', [ArticleController::class, 'show'])->name('blog.show');