<?php

namespace App\Http\Controllers\ModulD;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Pengeluaran;
use App\Models\Pesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        return view('modul_d.laporan.index', $this->data($request));
    }

    public function cetak(Request $request)
    {
        return view('modul_d.laporan.cetak', $this->data($request));
    }

    public function csv(Request $request)
    {
        $d = $this->data($request);
        $nama = 'laporan_'.$d['dari']->toDateString().'_sd_'.$d['sampai']->toDateString().'.csv';

        return response()->streamDownload(function () use ($d) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM supaya Excel baca UTF-8
            fputcsv($out, ['Laporan Rumah Makan Coto Makassar Gowa']);
            fputcsv($out, ['Periode', $d['dari']->format('d-m-Y').' s.d. '.$d['sampai']->format('d-m-Y')]);
            fputcsv($out, []);
            fputcsv($out, ['RINGKASAN']);
            fputcsv($out, ['Jumlah pesanan selesai', $d['jumlahPesanan']]);
            fputcsv($out, ['Total penjualan', $d['penjualan']]);
            fputcsv($out, ['Total pengeluaran', $d['pengeluaran']]);
            fputcsv($out, ['Laba kotor', $d['laba']]);
            fputcsv($out, []);
            fputcsv($out, ['PENJUALAN PER HARI']);
            fputcsv($out, ['Tanggal', 'Jumlah pesanan', 'Penjualan']);
            foreach ($d['perHari'] as $r) {
                fputcsv($out, [Carbon::parse($r->tgl)->format('d-m-Y'), $r->jumlah, $r->total]);
            }
            fputcsv($out, []);
            fputcsv($out, ['MENU TERLARIS']);
            fputcsv($out, ['Menu', 'Terjual', 'Penjualan']);
            foreach ($d['menuLaris'] as $r) {
                fputcsv($out, [$r->nama_menu, $r->terjual, $r->total]);
            }
            fputcsv($out, []);
            fputcsv($out, ['PENGELUARAN PER KATEGORI']);
            fputcsv($out, ['Kategori', 'Total']);
            foreach ($d['perKategori'] as $r) {
                fputcsv($out, [$r->kategori_pengeluaran, $r->total]);
            }
            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Hitung semua angka laporan untuk satu periode. */
    private function data(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
        ], ['sampai.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.']);
        if ($validator->fails()) {
            throw (new ValidationException($validator))->redirectTo(route('admin.laporan.index'));
        }

        $dari = $request->filled('dari') ? Carbon::parse($request->dari)->startOfDay() : now()->startOfMonth();
        $sampai = $request->filled('sampai') ? Carbon::parse($request->sampai)->endOfDay() : now()->endOfDay();

        // hanya pesanan berstatus selesai yang dihitung sebagai penjualan
        $pesanan = Pesanan::where('status_pesanan', 'selesai')->whereBetween('waktu_pesan', [$dari, $sampai]);

        $penjualan = (float) (clone $pesanan)->sum('total');
        $jumlahPesanan = (clone $pesanan)->count();

        $pengeluaranQ = Pengeluaran::whereDate('tanggal_pengeluaran', '>=', $dari->toDateString())
            ->whereDate('tanggal_pengeluaran', '<=', $sampai->toDateString());
        $totalPengeluaran = (float) (clone $pengeluaranQ)->sum('nominal');

        $perHari = (clone $pesanan)
            ->selectRaw('DATE(waktu_pesan) as tgl, COUNT(*) as jumlah, SUM(total) as total')
            ->groupBy('tgl')->orderBy('tgl')->get();

        $menuLaris = DetailPesanan::query()
            ->join('pesanan', 'pesanan.id', '=', 'detail_pesanan.pesanan_id')
            ->join('menu', 'menu.id', '=', 'detail_pesanan.menu_id')
            ->where('pesanan.status_pesanan', 'selesai')
            ->whereBetween('pesanan.waktu_pesan', [$dari, $sampai])
            ->selectRaw('menu.nama_menu as nama_menu, SUM(detail_pesanan.jumlah) as terjual, SUM(detail_pesanan.subtotal) as total')
            ->groupBy('menu.id', 'menu.nama_menu')
            ->orderByDesc('terjual')->limit(10)->get();

        $perKategori = (clone $pengeluaranQ)
            ->selectRaw('kategori_pengeluaran, SUM(nominal) as total')
            ->groupBy('kategori_pengeluaran')->orderByDesc('total')->get();

        return [
            'dari' => $dari,
            'sampai' => $sampai,
            'jumlahPesanan' => $jumlahPesanan,
            'penjualan' => $penjualan,
            'pengeluaran' => $totalPengeluaran,
            'laba' => $penjualan - $totalPengeluaran,
            'perHari' => $perHari,
            'menuLaris' => $menuLaris,
            'perKategori' => $perKategori,
        ];
    }
}
