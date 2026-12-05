<?php

use App\Http\Controllers\ModulC\Admin\MejaController;
use App\Http\Controllers\ModulC\Admin\ReservasiController as AdminReservasiController;
use App\Http\Controllers\ModulC\Publik\ReservasiPublikController;
use Illuminate\Support\Facades\Route;

/*
| Route Modul C: Meja, Reservasi, dan Ulasan
*/

// ---------- Publik (pelanggan, tanpa login) ----------
Route::get('/reservasi', [ReservasiPublikController::class, 'create'])->name('reservasi.create');
Route::post('/reservasi', [ReservasiPublikController::class, 'store'])->middleware('throttle:10,1')->name('reservasi.store');
Route::get('/reservasi/sukses/{reservasi}', [ReservasiPublikController::class, 'sukses'])->middleware('signed')->name('reservasi.sukses');

// ---------- Admin ----------
Route::middleware(['auth', 'role:pemilik,staf'])->prefix('admin')->name('admin.')->group(function () {
    // Pemilik dan Staf
    Route::get('meja', [MejaController::class, 'index'])->name('meja.index');
    Route::patch('meja/{meja}/status', [MejaController::class, 'updateStatus'])->name('meja.status');

    Route::get('reservasi', [AdminReservasiController::class, 'index'])->name('reservasi.index');
    Route::get('reservasi/create', [AdminReservasiController::class, 'create'])->name('reservasi.create');
    Route::post('reservasi', [AdminReservasiController::class, 'store'])->name('reservasi.store');
    Route::patch('reservasi/{reservasi}/status', [AdminReservasiController::class, 'updateStatus'])->name('reservasi.status');

    // Khusus Pemilik
    Route::middleware('role:pemilik')->group(function () {
        Route::resource('meja', MejaController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
    });
});
