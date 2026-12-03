<?php

namespace App\Http\Controllers\ModulB;

use App\Http\Controllers\Controller;
use App\Models\Meja;

class QrController extends Controller
{
    /**
     * Halaman cetak QR: satu QR untuk menu digital dan satu QR per meja
     * (menuju halaman pesan dengan meja terpilih). QR dibuat di browser.
     */
    public function index()
    {
        return view('modul_b.admin.qr', [
            'daftarMeja' => Meja::orderBy('nomor_meja')->get(),
        ]);
    }
}
