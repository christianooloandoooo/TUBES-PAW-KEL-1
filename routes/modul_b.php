<?php

use Illuminate\Support\Facades\Route;

/*
| Route Modul B: Menu dan Pesanan
| Halaman publik (tanpa login) taruh di bagian atas.
| Halaman admin taruh di dalam Route::middleware(['auth', 'role:pemilik,staf'])
|   ->prefix('admin')->name('admin.')->group(...).
*/
