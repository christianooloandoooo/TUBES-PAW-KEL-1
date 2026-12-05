<?php

use App\Http\Controllers\ModulC\Admin\MejaController;
use Illuminate\Support\Facades\Route;

/*
| Route Modul C: Meja, Reservasi, dan Ulasan
*/

// ---------- Admin ----------
Route::middleware(['auth', 'role:pemilik,staf'])->prefix('admin')->name('admin.')->group(function () {
    // Pemilik dan Staf
    Route::get('meja', [MejaController::class, 'index'])->name('meja.index');
    Route::patch('meja/{meja}/status', [MejaController::class, 'updateStatus'])->name('meja.status');

    // Khusus Pemilik
    Route::middleware('role:pemilik')->group(function () {
        Route::resource('meja', MejaController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
    });
});
