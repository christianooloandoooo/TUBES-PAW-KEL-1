<?php

use App\Http\Controllers\Admin\ShiftController;
use Illuminate\Support\Facades\Route;

/*
| Route Modul A (bagian shift dan presensi)
| Kelola pengguna ada di routes/web.php.
*/
Route::middleware(['auth', 'role:pemilik,staf'])->prefix('admin')->name('admin.')->group(function () {
    // Khusus Pemilik
    Route::middleware('role:pemilik')->group(function () {
        Route::resource('shift', ShiftController::class)->except('show');
    });
});
