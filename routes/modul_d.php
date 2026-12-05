<?php

use App\Http\Controllers\ModulD\BahanBakuController;
use App\Http\Controllers\ModulD\LaporanController;
use App\Http\Controllers\ModulD\PengeluaranController;
use App\Http\Controllers\ModulD\StokKeluarController;
use App\Http\Controllers\ModulD\StokMasukController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:pemilik,staf'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('stok-masuk', [StokMasukController::class, 'index'])->name('stok-masuk.index');
    Route::post('stok-masuk', [StokMasukController::class, 'store'])->name('stok-masuk.store');
    Route::get('stok-keluar', [StokKeluarController::class, 'index'])->name('stok-keluar.index');
    Route::post('stok-keluar', [StokKeluarController::class, 'store'])->name('stok-keluar.store');
    Route::resource('pengeluaran', PengeluaranController::class);

    Route::middleware('role:pemilik')->group(function () {
        Route::resource('bahan-baku', BahanBakuController::class);
        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
        Route::get('laporan/csv', [LaporanController::class, 'exportCsv'])->name('laporan.csv');
    });
});

Route::prefix('api/modul-d')->group(function () {
    Route::get('/bahan-baku', [BahanBakuController::class, 'apiIndex']);
    Route::get('/bahan-baku/{id}', [BahanBakuController::class, 'apiShow']);
});