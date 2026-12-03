<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik (pelanggan, TANPA login)
|--------------------------------------------------------------------------
| Route publik tiap modul ditaruh di routes/modul_*.php masing-masing.
*/
Route::get('/', fn () => view('public.home'))->name('home');

/*
|--------------------------------------------------------------------------
| Auth (Pemilik dan Staf)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Panel admin (wajib login: Pemilik dan Staf)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:pemilik,staf'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Khusus Pemilik: kelola pengguna (Modul A)
    Route::middleware('role:pemilik')->group(function () {
        Route::resource('pengguna', UserController::class)->except('show');
    });
});

/*
|--------------------------------------------------------------------------
| Route per modul (tiap orang edit file-nya sendiri agar tidak bentrok)
|--------------------------------------------------------------------------
*/
foreach (['modul_a', 'modul_b', 'modul_c', 'modul_d'] as $modul) {
    $file = __DIR__."/{$modul}.php";
    if (file_exists($file)) {
        require $file;
    }
}
