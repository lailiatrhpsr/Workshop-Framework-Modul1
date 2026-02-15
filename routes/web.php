<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

Route::get('/', [AuthController::class, 'showLoginForm']); 
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    
    Route::get('/home', [AdminController::class, 'dashboard'])->name('home');
    
    Route::get('/kategori', [AdminController::class, 'indexKategori'])->name('kategori');
    Route::post('/kategori', [AdminController::class, 'storeKategori'])->name('kategori.store');

    Route::get('/buku', [AdminController::class, 'indexBuku'])->name('buku');
    Route::post('/buku', [AdminController::class, 'storeBuku'])->name('buku.store');
});