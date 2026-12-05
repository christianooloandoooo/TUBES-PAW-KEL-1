<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\Pengeluaran;
use App\Models\Presensi;
use App\Models\Pesanan;
use App\Models\Reservasi;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = today();
        $pesananHariIni = Pesanan::whereDate('waktu_pesan', $hariIni);

        $data = [
            'pesananHariIni' => (clone $pesananHariIni)->where('status_pesanan', '!=', 'dibatalkan')->count(),
            'pesananAktif' => Pesanan::whereIn('status_pesanan', ['menunggu', 'diproses', 'disajikan'])->count(),
            'pendapatanHariIni' => (float) (clone $pesananHariIni)->where('status_pesanan', 'selesai')->sum('total'),
            'reservasiHariIni' => Reservasi::whereDate('tanggal_reservasi', $hariIni)->whereIn('status_reservasi', ['menunggu', 'dikonfirmasi'])->count(),
            'bahanMenipis' => BahanBaku::whereColumn('stok', '<=', 'stok_minimum')->orderBy('stok')->get(),
            'presensiHariIni' => Presensi::whereDate('tanggal', $hariIni)->where('status_kehadiran', 'hadir')->count(),
        ];

        if (auth()->user()->isPemilik()) {
            $data['pengeluaranBulanIni'] = (float) Pengeluaran::whereDate('tanggal_pengeluaran', '>=', now()->startOfMonth()->toDateString())->sum('nominal');
            $data['pendapatanBulanIni'] = (float) Pesanan::where('status_pesanan', 'selesai')->whereDate('waktu_pesan', '>=', now()->startOfMonth()->toDateString())->sum('total');
        }

        return view('admin.dashboard', $data);
    }
}
