<?php

use App\Http\Controllers\Admin\{PresensiController, PresensiSayaController, ShiftController};
use Illuminate\Support\Facades\Route;

/*
| Route Modul A (bagian shift dan presensi)
| Kelola pengguna ada di routes/web.php.
*/
Route::middleware(['auth', 'role:pemilik,staf'])->prefix('admin')->name('admin.')->group(function () {
    // Presensi milik sendiri (Pemilik dan Staf)
    Route::get('presensi-saya', [PresensiSayaController::class, 'index'])->name('presensi-saya.index');
    Route::post('presensi-saya/masuk', [PresensiSayaController::class, 'masuk'])->name('presensi-saya.masuk');
    Route::post('presensi-saya/pulang', [PresensiSayaController::class, 'pulang'])->name('presensi-saya.pulang');
    Route::post('presensi-saya/izin', [PresensiSayaController::class, 'izin'])->name('presensi-saya.izin');

    // Khusus Pemilik
    Route::middleware('role:pemilik')->group(function () {
        Route::resource('shift', ShiftController::class)->except('show');

        Route::get('presensi/rekap', [PresensiController::class, 'rekap'])->name('presensi.rekap');
        Route::resource('presensi', PresensiController::class)->except('show');
    });
});
