<?php

use Illuminate\Support\Facades\Route;

/*
| Route Modul D: Stok, Pengeluaran, Laporan, dan Dashboard
| Halaman publik (tanpa login) taruh di bagian atas.
| Halaman admin taruh di dalam Route::middleware(['auth', 'role:pemilik,staf'])
|   ->prefix('admin')->name('admin.')->group(...).
*/
