<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriAlatController;
use App\Http\Controllers\AlatOutdoorController;
use App\Http\Controllers\PenyewaanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\LoginController;

// Route Autentikasi (Bisa diakses tanpa login)
Route::get('login', [LoginController::class, 'showLogin'])->name('login');
Route::post('login', [LoginController::class, 'login'])->name('login.proses');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Semua Route di dalam group ini WAJIB login terlebih dahulu
Route::middleware(['auth'])->group(function () {
    
    Route::get('/', function () {
        return redirect()->route('penyewaan.index');
    });

    Route::resource('kategori', KategoriAlatController::class);
    Route::resource('alat', AlatOutdoorController::class);
    Route::resource('penyewaan', PenyewaanController::class);
    Route::resource('pengembalian', PengembalianController::class);
});