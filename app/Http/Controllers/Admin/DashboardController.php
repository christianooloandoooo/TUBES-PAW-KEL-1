<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\DetailPesanan;
use App\Models\Pengeluaran;
use App\Models\Pesanan;
use App\Models\Presensi;
use App\Models\Reservasi;
use App\Models\Ulasan;
use App\Models\User;
use App\Support\StatusPesanan;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $hariIni = today();
        $pesananHariIniQuery = Pesanan::whereDate('waktu_pesan', $hariIni);

        $pesananAktifQuery = Pesanan::whereIn('status_pesanan', [
            StatusPesanan::MENUNGGU,
            StatusPesanan::DIPROSES,
            StatusPesanan::DISAJIKAN,
        ]);

        $data = [
            'pesananHariIni' => (clone $pesananHariIniQuery)
                ->where('status_pesanan', '!=', StatusPesanan::DIBATALKAN)
                ->count(),
            'pesananAktif' => (clone $pesananAktifQuery)->count(),
            'potensiAktif' => (float) (clone $pesananAktifQuery)->sum('total'),
            'statusHariIni' => (clone $pesananHariIniQuery)
                ->selectRaw('status_pesanan, COUNT(*) as jumlah')
                ->groupBy('status_pesanan')
                ->pluck('jumlah', 'status_pesanan'),
            'pendapatanHariIni' => (float) (clone $pesananHariIniQuery)
                ->where('status_pesanan', StatusPesanan::SELESAI)
                ->sum('total'),
            'reservasiHariIni' => Reservasi::whereDate('tanggal_reservasi', $hariIni)
                ->whereIn('status_reservasi', ['menunggu', 'dikonfirmasi'])
                ->count(),
            'bahanMenipis' => BahanBaku::whereColumn('stok', '<=', 'stok_minimum')->orderBy('stok')->get(),
            'presensiHariIni' => Presensi::whereDate('tanggal', $hariIni)
                ->where('status_kehadiran', 'hadir')
                ->count(),
            'totalStaf' => User::where('role', 'staf')->count(),
        ];

        if (auth()->user()->isPemilik()) {
            [$periodeKey, $labelPeriode, $mulai, $selesai] = $this->resolvePeriode($request->input('periode'));

            $data = array_merge(
                $data,
                $this->buildOwnerAnalytics($mulai, $selesai, $periodeKey, $labelPeriode, $data)
            );
        }

        return view('admin.dashboard', $data);
    }

    /**
     * Tentukan rentang tanggal analisis berdasarkan pilihan periode owner.
     *
     * @return array{0: string, 1: string, 2: Carbon, 3: Carbon}
     */
    private function resolvePeriode(?string $periode): array
    {
        $hariIni = today();

        return match ($periode) {
            '14' => ['14', '14 hari terakhir', $hariIni->copy()->subDays(13), $hariIni->copy()],
            '30' => ['30', '30 hari terakhir', $hariIni->copy()->subDays(29), $hariIni->copy()],
            'bulan_ini' => ['bulan_ini', 'Bulan ini', $hariIni->copy()->startOfMonth(), $hariIni->copy()],
            default => ['7', '7 hari terakhir', $hariIni->copy()->subDays(6), $hariIni->copy()],
        };
    }

    /**
     * Susun metrik keuangan, grafik penjualan, dan ringkasan analitik khusus pemilik.
     */
    private function buildOwnerAnalytics(
        Carbon $mulai,
        Carbon $selesai,
        string $periodeKey,
        string $labelPeriode,
        array $ringkasanHarian
    ): array {
        $hariIni = today();
        $kemarin = $hariIni->copy()->subDay();
        $awalBulanIni = $hariIni->copy()->startOfMonth();
        $awalBulanLalu = $hariIni->copy()->subMonthNoOverflow()->startOfMonth();
        $batasBulanLalu = $hariIni->copy()->subMonthNoOverflow()->endOfDay();

        $pendapatanKemarin = (float) Pesanan::whereDate('waktu_pesan', $kemarin)
            ->where('status_pesanan', StatusPesanan::SELESAI)
            ->sum('total');
        $pesananKemarin = Pesanan::whereDate('waktu_pesan', $kemarin)
            ->where('status_pesanan', '!=', StatusPesanan::DIBATALKAN)
            ->count();
        $pesananSelesaiHariIni = Pesanan::whereDate('waktu_pesan', $hariIni)
            ->where('status_pesanan', StatusPesanan::SELESAI)
            ->count();

        $pesananBulanIniQuery = Pesanan::where('status_pesanan', StatusPesanan::SELESAI)
            ->whereBetween('waktu_pesan', [$awalBulanIni->copy()->startOfDay(), $hariIni->copy()->endOfDay()]);

        $pendapatanBulanIni = (float) (clone $pesananBulanIniQuery)->sum('total');
        $transaksiBulanIni = (clone $pesananBulanIniQuery)->count();
        $rataRataTransaksiBulanIni = $transaksiBulanIni > 0 ? $pendapatanBulanIni / $transaksiBulanIni : 0.0;

        $pendapatanBulanLalu = (float) Pesanan::where('status_pesanan', StatusPesanan::SELESAI)
            ->whereBetween('waktu_pesan', [$awalBulanLalu->copy()->startOfDay(), $batasBulanLalu])
            ->sum('total');

        $pengeluaranBulanIni = (float) Pengeluaran::whereDate('tanggal_pengeluaran', '>=', $awalBulanIni->toDateString())
            ->whereDate('tanggal_pengeluaran', '<=', $hariIni->toDateString())
            ->sum('nominal');

        $selisihBulanIni = $pendapatanBulanIni - $pengeluaranBulanIni;
        $marginBulanIni = $pendapatanBulanIni > 0 ? round(($selisihBulanIni / $pendapatanBulanIni) * 100, 1) : null;
        $topPengeluaranBulanIni = $this->queryPengeluaranPerKategori($awalBulanIni, $hariIni)->first();

        $trend = $this->buildDailyTrend($mulai, $selesai);
        $menuTerlaris = $this->queryMenuTerlaris($mulai, $selesai, 5);
        $penjualanPerKategori = $this->queryPenjualanPerKategori($mulai, $selesai);
        $pengeluaranPerKategori = $this->queryPengeluaranPerKategori($mulai, $selesai);

        $penjualanPeriode = array_sum($trend['penjualan']);
        $pengeluaranPeriode = array_sum($trend['pengeluaran']);
        $jumlahPesananPeriode = array_sum($trend['jumlahPesanan']);
        $jumlahHari = max(1, count($trend['labels']));
        $rataRataHarianPeriode = $penjualanPeriode / $jumlahHari;
        $aovPeriode = $jumlahPesananPeriode > 0 ? $penjualanPeriode / $jumlahPesananPeriode : 0.0;

        $hariTerbaik = $this->findBestSalesDay($trend['labels'], $trend['penjualan']);

        $totalUlasan = Ulasan::count();
        $rataRataRating = $totalUlasan > 0 ? round((float) Ulasan::avg('rating'), 1) : 0.0;
        $ulasanTerbaru = Ulasan::orderByDesc('tanggal_ulasan')->orderByDesc('id')->limit(3)->get();

        $insightPemilik = $this->buildOwnerInsights(
            $ringkasanHarian,
            $selisihBulanIni,
            $pengeluaranBulanIni,
            $topPengeluaranBulanIni,
            $menuTerlaris,
            $hariTerbaik,
            $labelPeriode
        );

        return [
            'periodeAktif' => $periodeKey,
            'labelPeriode' => $labelPeriode,
            'mulaiPeriode' => $mulai,
            'selesaiPeriode' => $selesai,
            'pendapatanKemarin' => $pendapatanKemarin,
            'pesananKemarin' => $pesananKemarin,
            'pesananSelesaiHariIni' => $pesananSelesaiHariIni,
            'pendapatanBulanIni' => $pendapatanBulanIni,
            'pendapatanBulanLalu' => $pendapatanBulanLalu,
            'transaksiBulanIni' => $transaksiBulanIni,
            'rataRataTransaksiBulanIni' => $rataRataTransaksiBulanIni,
            'pengeluaranBulanIni' => $pengeluaranBulanIni,
            'topPengeluaranBulanIni' => $topPengeluaranBulanIni,
            'selisihBulanIni' => $selisihBulanIni,
            'marginBulanIni' => $marginBulanIni,
            'chartTrend' => $trend,
            'penjualanPeriode' => $penjualanPeriode,
            'pengeluaranPeriode' => $pengeluaranPeriode,
            'selisihPeriode' => $penjualanPeriode - $pengeluaranPeriode,
            'jumlahPesananPeriode' => $jumlahPesananPeriode,
            'rataRataHarianPeriode' => $rataRataHarianPeriode,
            'aovPeriode' => $aovPeriode,
            'hariTerbaik' => $hariTerbaik,
            'penjualanPerKategori' => $penjualanPerKategori,
            'menuTerlaris' => $menuTerlaris,
            'pengeluaranPerKategori' => $pengeluaranPerKategori,
            'totalUlasan' => $totalUlasan,
            'rataRataRating' => $rataRataRating,
            'ulasanTerbaru' => $ulasanTerbaru,
            'insightPemilik' => $insightPemilik,
        ];
    }

    /**
     * Bangun deret harian penjualan, pengeluaran, dan jumlah pesanan tanpa tanggal bolong.
     *
     * @return array{labels: list<string>, penjualan: list<float>, pengeluaran: list<float>, jumlahPesanan: list<int>}
     */
    private function buildDailyTrend(Carbon $mulai, Carbon $selesai): array
    {
        $penjualanHarian = Pesanan::where('status_pesanan', StatusPesanan::SELESAI)
            ->whereBetween('waktu_pesan', [$mulai->copy()->startOfDay(), $selesai->copy()->endOfDay()])
            ->selectRaw('DATE(waktu_pesan) as tgl, COUNT(*) as jumlah, COALESCE(SUM(total), 0) as total')
            ->groupBy('tgl')
            ->orderBy('tgl')
            ->get()
            ->keyBy(fn ($row) => Carbon::parse($row->tgl)->toDateString());

        $pengeluaranHarian = Pengeluaran::whereDate('tanggal_pengeluaran', '>=', $mulai->toDateString())
            ->whereDate('tanggal_pengeluaran', '<=', $selesai->toDateString())
            ->selectRaw('DATE(tanggal_pengeluaran) as tgl, COALESCE(SUM(nominal), 0) as total')
            ->groupBy('tgl')
            ->orderBy('tgl')
            ->get()
            ->keyBy(fn ($row) => Carbon::parse($row->tgl)->toDateString());

        $labels = [];
        $penjualan = [];
        $pengeluaran = [];
        $jumlahPesanan = [];

        foreach (CarbonPeriod::create($mulai, $selesai) as $tanggal) {
            $key = $tanggal->toDateString();
            $rowJual = $penjualanHarian->get($key);
            $rowKeluar = $pengeluaranHarian->get($key);

            $labels[] = $tanggal->translatedFormat('d M');
            $penjualan[] = $rowJual ? (float) $rowJual->total : 0.0;
            $pengeluaran[] = $rowKeluar ? (float) $rowKeluar->total : 0.0;
            $jumlahPesanan[] = $rowJual ? (int) $rowJual->jumlah : 0;
        }

        return [
            'labels' => $labels,
            'penjualan' => $penjualan,
            'pengeluaran' => $pengeluaran,
            'jumlahPesanan' => $jumlahPesanan,
        ];
    }

    private function queryMenuTerlaris(Carbon $mulai, Carbon $selesai, int $limit)
    {
        return DetailPesanan::query()
            ->join('pesanan', 'pesanan.id', '=', 'detail_pesanan.pesanan_id')
            ->join('menu', 'menu.id', '=', 'detail_pesanan.menu_id')
            ->where('pesanan.status_pesanan', StatusPesanan::SELESAI)
            ->whereBetween('pesanan.waktu_pesan', [$mulai->copy()->startOfDay(), $selesai->copy()->endOfDay()])
            ->selectRaw('menu.nama_menu as nama_menu, SUM(detail_pesanan.jumlah) as terjual, SUM(detail_pesanan.subtotal) as total')
            ->groupBy('menu.id', 'menu.nama_menu')
            ->orderByDesc('terjual')
            ->orderByDesc('total')
            ->limit($limit)
            ->get();
    }

    private function queryPenjualanPerKategori(Carbon $mulai, Carbon $selesai)
    {
        return DetailPesanan::query()
            ->join('pesanan', 'pesanan.id', '=', 'detail_pesanan.pesanan_id')
            ->join('menu', 'menu.id', '=', 'detail_pesanan.menu_id')
            ->join('kategori_menu', 'kategori_menu.id', '=', 'menu.kategori_menu_id')
            ->where('pesanan.status_pesanan', StatusPesanan::SELESAI)
            ->whereBetween('pesanan.waktu_pesan', [$mulai->copy()->startOfDay(), $selesai->copy()->endOfDay()])
            ->selectRaw('kategori_menu.nama_kategori as nama_kategori, SUM(detail_pesanan.jumlah) as terjual, SUM(detail_pesanan.subtotal) as total')
            ->groupBy('kategori_menu.id', 'kategori_menu.nama_kategori')
            ->orderByDesc('total')
            ->get();
    }

    private function queryPengeluaranPerKategori(Carbon $mulai, Carbon $selesai)
    {
        return Pengeluaran::whereDate('tanggal_pengeluaran', '>=', $mulai->toDateString())
            ->whereDate('tanggal_pengeluaran', '<=', $selesai->toDateString())
            ->selectRaw('kategori_pengeluaran, SUM(nominal) as total')
            ->groupBy('kategori_pengeluaran')
            ->orderByDesc('total')
            ->get();
    }

    /**
     * @param  list<string>  $labels
     * @param  list<float>  $penjualan
     * @return array{tanggal: string, total: float}|null
     */
    private function findBestSalesDay(array $labels, array $penjualan): ?array
    {
        if (empty($penjualan)) {
            return null;
        }

        $maxVal = max($penjualan);
        if ($maxVal <= 0) {
            return null;
        }

        $index = array_search($maxVal, $penjualan, true);

        return [
            'tanggal' => $labels[$index] ?? '-',
            'total' => $maxVal,
        ];
    }

    /**
     * Hasilkan ringkasan poin analitik cepat agar pemilik mudah membaca kondisi bisnis.
     *
     * @return list<array{tipe: string, pesan: string}>
     */
    private function buildOwnerInsights(
        array $ringkasanHarian,
        float $selisihBulanIni,
        float $pengeluaranBulanIni,
        $topPengeluaranBulanIni,
        $menuTerlaris,
        ?array $hariTerbaik,
        string $labelPeriode
    ): array {
        $insights = [];

        if ($ringkasanHarian['pesananAktif'] > 0) {
            $insights[] = [
                'tipe' => 'primary',
                'pesan' => $ringkasanHarian['pesananAktif'].' pesanan masih aktif dengan potensi omzet Rp '.number_format($ringkasanHarian['potensiAktif'], 0, ',', '.').'.',
            ];
        }

        if ($selisihBulanIni < 0 && $pengeluaranBulanIni > 0) {
            $detailTop = $topPengeluaranBulanIni
                ? ' Pos terbesar bulan ini: '.$topPengeluaranBulanIni->kategori_pengeluaran.' (Rp '.number_format((float) $topPengeluaranBulanIni->total, 0, ',', '.').').'
                : '';
            $insights[] = [
                'tipe' => 'danger',
                'pesan' => 'Bulan ini masih defisit Rp '.number_format(abs($selisihBulanIni), 0, ',', '.').' karena pengeluaran lebih besar dari pendapatan selesai.'.$detailTop,
            ];
        } elseif ($selisihBulanIni > 0) {
            $insights[] = [
                'tipe' => 'success',
                'pesan' => 'Bulan ini mencatat surplus Rp '.number_format($selisihBulanIni, 0, ',', '.').' dari pesanan yang sudah selesai.',
            ];
        }

        if ($hariTerbaik) {
            $insights[] = [
                'tipe' => 'info',
                'pesan' => 'Puncak penjualan ('.$labelPeriode.') terjadi pada '.$hariTerbaik['tanggal'].' sebesar Rp '.number_format($hariTerbaik['total'], 0, ',', '.').'.',
            ];
        }

        if ($menuTerlaris->isNotEmpty()) {
            $topMenu = $menuTerlaris->first();
            $insights[] = [
                'tipe' => 'secondary',
                'pesan' => 'Menu paling laris: '.$topMenu->nama_menu.' ('.$topMenu->terjual.' porsi terjual, Rp '.number_format((float) $topMenu->total, 0, ',', '.').').',
            ];
        }

        if ($ringkasanHarian['bahanMenipis']->isNotEmpty()) {
            $insights[] = [
                'tipe' => 'warning',
                'pesan' => $ringkasanHarian['bahanMenipis']->count().' bahan baku sudah mencapai batas stok minimum dan perlu segera dibeli.',
            ];
        }

        return $insights;
    }
}
