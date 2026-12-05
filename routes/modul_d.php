<?php

use App\Http\Controllers\ModulD\BahanBakuController;
use App\Http\Controllers\ModulD\LaporanController;
use App\Http\Controllers\ModulD\PengeluaranController;
use App\Http\Controllers\ModulD\StokKeluarController;
use App\Http\Controllers\ModulD\StokMasukController;
use Illuminate\Support\Facades\Route;

/*
| Route Modul D: Stok, Pengeluaran, Laporan
*/
Route::middleware(['auth', 'role:pemilik,staf'])->prefix('admin')->name('admin.')->group(function () {
    // Bahan baku: semua bisa lihat, hanya pemilik yang ubah
    Route::get('bahan', [BahanBakuController::class, 'index'])->name('bahan.index');

    // Stok masuk dan keluar: pemilik dan staf
    Route::get('stok-masuk', [StokMasukController::class, 'index'])->name('stok-masuk.index');
    Route::post('stok-masuk', [StokMasukController::class, 'store'])->name('stok-masuk.store');
    Route::get('stok-keluar', [StokKeluarController::class, 'index'])->name('stok-keluar.index');
    Route::post('stok-keluar', [StokKeluarController::class, 'store'])->name('stok-keluar.store');

    Route::middleware('role:pemilik')->group(function () {
        Route::get('bahan/create', [BahanBakuController::class, 'create'])->name('bahan.create');
        Route::post('bahan', [BahanBakuController::class, 'store'])->name('bahan.store');
        Route::get('bahan/{bahan}/edit', [BahanBakuController::class, 'edit'])->name('bahan.edit');
        Route::put('bahan/{bahan}', [BahanBakuController::class, 'update'])->name('bahan.update');
        Route::delete('bahan/{bahan}', [BahanBakuController::class, 'destroy'])->name('bahan.destroy');

        Route::resource('pengeluaran', PengeluaranController::class)->except('show');

        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/csv', [LaporanController::class, 'csv'])->name('laporan.csv');
        Route::get('laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
    });
});
