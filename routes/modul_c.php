<?php

use App\Http\Controllers\ModulC\Admin\MejaController;
use App\Http\Controllers\ModulC\Admin\ReservasiController as AdminReservasiController;
use App\Http\Controllers\ModulC\Admin\UlasanController as AdminUlasanController;
use App\Http\Controllers\ModulC\Publik\ReservasiPublikController;
use App\Http\Controllers\ModulC\Publik\UlasanPublikController;
use Illuminate\Support\Facades\Route;

/*
| Route Modul C: Meja, Reservasi, dan Ulasan
*/

// ---------- Publik (pelanggan, tanpa login) ----------
Route::get('/reservasi', [ReservasiPublikController::class, 'create'])->name('reservasi.create');
Route::post('/reservasi', [ReservasiPublikController::class, 'store'])->middleware('throttle:10,1')->name('reservasi.store');
Route::get('/reservasi/sukses/{reservasi}', [ReservasiPublikController::class, 'sukses'])->middleware('signed')->name('reservasi.sukses');

Route::get('/ulasan', [UlasanPublikController::class, 'index'])->name('ulasan.index');
Route::post('/ulasan', [UlasanPublikController::class, 'store'])->middleware('throttle:5,1')->name('ulasan.store');

// ---------- Admin ----------
Route::middleware(['auth', 'role:pemilik,staf'])->prefix('admin')->name('admin.')->group(function () {
    // Pemilik dan Staf
    Route::get('meja', [MejaController::class, 'index'])->name('meja.index');
    Route::patch('meja/{meja}/status', [MejaController::class, 'updateStatus'])->name('meja.status');

    Route::get('reservasi', [AdminReservasiController::class, 'index'])->name('reservasi.index');
    Route::get('reservasi/create', [AdminReservasiController::class, 'create'])->name('reservasi.create');
    Route::post('reservasi', [AdminReservasiController::class, 'store'])->name('reservasi.store');
    Route::patch('reservasi/{reservasi}/status', [AdminReservasiController::class, 'updateStatus'])->name('reservasi.status');

    Route::get('ulasan', [AdminUlasanController::class, 'index'])->name('ulasan.index');

    // Khusus Pemilik
    Route::middleware('role:pemilik')->group(function () {
        Route::resource('meja', MejaController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
        Route::patch('ulasan/{ulasan}/moderasi', [AdminUlasanController::class, 'moderasi'])->name('ulasan.moderasi');
        Route::delete('ulasan/{ulasan}', [AdminUlasanController::class, 'destroy'])->name('ulasan.destroy');
    });
});
