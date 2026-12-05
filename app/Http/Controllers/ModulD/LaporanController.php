<?php

namespace App\Http\Controllers\ModulD;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\Pengeluaran;
use App\Models\StokKeluar;
use App\Models\StokMasuk;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        return view('modul_d.laporan.index', $this->siapkanDataLaporan($request));
    }

    public function cetak(Request $request)
    {
        return view('modul_d.laporan.cetak', $this->siapkanDataLaporan($request));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $data = $this->siapkanDataLaporan($request);
        $filename = 'laporan-modul-d-' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Jenis', 'Tanggal', 'Keterangan', 'Jumlah / Nominal']);

            foreach ($data['stokMasuk'] as $m) {
                fputcsv($handle, [
                    'Stok Masuk',
                    \Illuminate\Support\Carbon::parse($m->tanggal_masuk)->format('Y-m-d'),
                    $m->bahanBaku->nama_bahan ?? '-',
                    '+' . $m->jumlah,
                ]);
            }

            foreach ($data['stokKeluar'] as $k) {
                fputcsv($handle, [
                    'Stok Keluar',
                    \Illuminate\Support\Carbon::parse($k->tanggal_keluar)->format('Y-m-d'),
                    ($k->bahanBaku->nama_bahan ?? '-') . ' (' . ($k->keperluan ?? '-') . ')',
                    '-' . $k->jumlah,
                ]);
            }

            foreach ($data['pengeluaran'] as $p) {
                fputcsv($handle, [
                    'Pengeluaran',
                    \Illuminate\Support\Carbon::parse($p->tanggal_pengeluaran)->format('Y-m-d'),
                    $p->judul_pengeluaran . ' [' . $p->kategori . ']',
                    $p->nominal,
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function siapkanDataLaporan(Request $request): array
    {
        $dari = $request->input('dari');
        $sampai = $request->input('sampai');

        $masukQuery = StokMasuk::with('bahanBaku');
        $keluarQuery = StokKeluar::with('bahanBaku');
        $pengeluaranQuery = Pengeluaran::query();

        if ($dari) {
            $masukQuery->whereDate('tanggal_masuk', '>=', $dari);
            $keluarQuery->whereDate('tanggal_keluar', '>=', $dari);
            $pengeluaranQuery->whereDate('tanggal_pengeluaran', '>=', $dari);
        }

        if ($sampai) {
            $masukQuery->whereDate('tanggal_masuk', '<=', $sampai);
            $keluarQuery->whereDate('tanggal_keluar', '<=', $sampai);
            $pengeluaranQuery->whereDate('tanggal_pengeluaran', '<=', $sampai);
        }

        $stokMasuk = $masukQuery->latest('tanggal_masuk')->get();
        $stokKeluar = $keluarQuery->latest('tanggal_keluar')->get();
        $pengeluaran = $pengeluaranQuery->latest('tanggal_pengeluaran')->get();
        $bahanMenipis = BahanBaku::whereColumn('stok_tersedia', '<=', 'batas_minimum')
            ->orderBy('nama_bahan')
            ->get();
        $totalPengeluaran = (float) $pengeluaran->sum('nominal');

        return compact(
            'stokMasuk',
            'stokKeluar',
            'pengeluaran',
            'bahanMenipis',
            'totalPengeluaran',
            'dari',
            'sampai'
        );
    }
}