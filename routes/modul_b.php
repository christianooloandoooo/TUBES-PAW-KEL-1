
<?php

use App\Http\Controllers\ModulB\KategoriMenuController;
use App\Http\Controllers\ModulB\MenuController;
use App\Http\Controllers\ModulB\MenuPublikController;
use App\Http\Controllers\ModulB\PesananController;
use App\Http\Controllers\ModulB\PesananPublikController;
use App\Http\Controllers\ModulB\QrController;
use Illuminate\Support\Facades\Route;

/*
| Route Modul B: Menu dan Pesanan
*/

// ---------- Halaman publik (pelanggan, tanpa login) ----------
Route::get('/menu', [MenuPublikController::class, 'index'])
    ->name('menu.index');

// Proses pemesanan langsung dari katalog menu
Route::post('/pesan', [PesananPublikController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('pesan.store');

// Link lama /pesan (GET): ke status pesanan terakhir, atau ke katalog
Route::get('/pesan', function () {
    $id = session('pesanan_terakhir');

    if ($id && \App\Models\Pesanan::whereKey($id)->exists()) {
        return redirect(\Illuminate\Support\Facades\URL::signedRoute('pesan.sukses', ['pesanan' => $id]));
    }

    return redirect()->route('menu.index', request()->query());
});

// Halaman sukses setelah pesanan berhasil
Route::get('/pesan/sukses/{pesanan}', [PesananPublikController::class, 'sukses'])
    ->middleware('signed')
    ->name('pesan.sukses');

// ---------- Halaman admin ----------
Route::middleware(['auth', 'role:pemilik,staf'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Pemilik dan Staf
        // Pemilik dan Staf
        Route::get('pesanan', [PesananController::class, 'index'])
            ->name('pesanan.index');

        Route::get('pesanan/{pesanan}', [PesananController::class, 'show'])
            ->name('pesanan.show');

        Route::patch('pesanan/{pesanan}/status', [PesananController::class, 'updateStatus'])
            ->name('pesanan.status');

        Route::delete('pesanan/{pesanan}', [PesananController::class, 'destroy'])
            ->name('pesanan.destroy');

        Route::get('qr', [QrController::class, 'index'])
            ->name('qr.index');

        // Khusus Pemilik: kelola menu dan kategori
        Route::middleware('role:pemilik')->group(function () {

            Route::resource('kategori-menu', KategoriMenuController::class)
                ->except('show')
                ->parameters(['kategori-menu' => 'kategori']);

            Route::resource('menu', MenuController::class)
                ->except('show');
        });
    });
