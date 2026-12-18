@extends('layouts.admin')
@section('title', 'Dashboard')
@use('App\Support\StatusPesanan')

@push('styles')
<style>
    .kpi-card {
        border: 0;
        border-radius: .75rem;
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .kpi-card:hover {
        transform: translateY(-2px);
    }
    .kpi-accent-primary { border-top: 3px solid #0d6efd; }
    .kpi-accent-success { border-top: 3px solid #198754; }
    .kpi-accent-danger  { border-top: 3px solid #dc3545; }
    .kpi-accent-warning { border-top: 3px solid #ffc107; }
    .kpi-accent-info    { border-top: 3px solid #0dcaf0; }
    .kpi-accent-dark    { border-top: 3px solid #212529; }
    .chart-wrap {
        position: relative;
        height: 300px;
    }
    .chart-wrap-sm {
        position: relative;
        height: 220px;
    }
</style>
@endpush

@section('content')
    {{-- Header & Filter Periode --}}
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h3 class="mb-1 fw-bold">Dashboard</h3>
            <p class="text-muted mb-0">
                Halo, <strong>{{ auth()->user()->name }}</strong> ({{ ucfirst(auth()->user()->role) }}).
                Ringkasan hari ini, {{ today()->format('d-m-Y') }}.
            </p>
        </div>

        @if (auth()->user()->isPemilik())
            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="btn-group btn-group-sm" role="group" aria-label="Pilih periode grafik">
                    @foreach (['7' => '7 Hari', '14' => '14 Hari', '30' => '30 Hari', 'bulan_ini' => 'Bulan Ini'] as $kode => $namaPeriode)
                        <a href="{{ route('admin.dashboard', ['periode' => $kode]) }}"
                           class="btn {{ $periodeAktif === $kode ? 'btn-dark' : 'btn-outline-secondary bg-white' }}">
                            {{ $namaPeriode }}
                        </a>
                    @endforeach
                </div>
                <a href="{{ route('admin.laporan.index') }}" class="btn btn-sm btn-outline-primary bg-white">
                    Laporan Lengkap &rarr;
                </a>
            </div>
        @endif
    </div>

    {{-- Baris 1: Ringkasan Operasional Hari Ini --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card shadow-sm h-100 kpi-card kpi-accent-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted small">Pesanan hari ini</span>
                        @if (auth()->user()->isPemilik())
                            @php $selisihOrder = $pesananHariIni - $pesananKemarin; @endphp
                            <span class="badge {{ $selisihOrder > 0 ? 'text-bg-success' : ($selisihOrder < 0 ? 'text-bg-warning' : 'text-bg-light text-muted') }}">
                                {{ $selisihOrder > 0 ? '+'.$selisihOrder : ($selisihOrder < 0 ? $selisihOrder : 'Sama') }} vs kemarin
                            </span>
                        @endif
                    </div>
                    <div class="fs-3 fw-bold">{{ $pesananHariIni }}</div>
                    <div class="small text-muted">
                        {{ $pesananAktif }} masih berjalan
                        &middot; <a href="{{ route('admin.pesanan.index') }}" class="text-decoration-none">Lihat</a>
                    </div>
                </div>
            </div>
        </div>

        @if (auth()->user()->isPemilik())
            <div class="col-6 col-xl-3">
                <div class="card shadow-sm h-100 kpi-card kpi-accent-success">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted small">Pendapatan hari ini</span>
                            @if ($pendapatanKemarin > 0)
                                @php $deltaHariPct = round((($pendapatanHariIni - $pendapatanKemarin) / $pendapatanKemarin) * 100); @endphp
                                <span class="badge {{ $deltaHariPct >= 0 ? 'text-bg-success' : 'text-bg-danger' }}">
                                    {{ $deltaHariPct >= 0 ? '+'.$deltaHariPct : $deltaHariPct }}% vs kemarin
                                </span>
                            @endif
                        </div>
                        <div class="fs-3 fw-bold text-success">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</div>
                        <div class="small text-muted">
                            dari {{ $pesananSelesaiHariIni }} pesanan selesai
                        </div>
                        @if ($potensiAktif > 0)
                            <div class="small text-primary mt-1">
                                Potensi aktif: Rp {{ number_format($potensiAktif, 0, ',', '.') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <div class="col-6 col-xl-3">
            <div class="card shadow-sm h-100 kpi-card kpi-accent-info">
                <div class="card-body">
                    <div class="text-muted small mb-1">Reservasi hari ini</div>
                    <div class="fs-3 fw-bold">{{ $reservasiHariIni }}</div>
                    <div class="small">
                        <a href="{{ route('admin.reservasi.index', ['tanggal' => today()->toDateString()]) }}" class="text-decoration-none">Lihat jadwal</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card shadow-sm h-100 kpi-card kpi-accent-dark">
                <div class="card-body">
                    <div class="text-muted small mb-1">Staf hadir hari ini</div>
                    <div class="fs-3 fw-bold">
                        {{ $presensiHariIni }}
                        @if ($totalStaf > 0)
                            <span class="fs-6 fw-normal text-muted">/ {{ $totalStaf }} staf</span>
                        @endif
                    </div>
                    @if (auth()->user()->isPemilik())
                        <div class="small">
                            <a href="{{ route('admin.presensi.index') }}" class="text-decoration-none">Data presensi</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if (auth()->user()->isPemilik())
        {{-- Baris 2: Ringkasan Keuangan Bulan Ini --}}
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card shadow-sm h-100 border-0 rounded-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted small">Pendapatan bulan ini</span>
                            @if ($pendapatanBulanLalu > 0)
                                @php $deltaBulanPct = round((($pendapatanBulanIni - $pendapatanBulanLalu) / $pendapatanBulanLalu) * 100, 1); @endphp
                                <span class="badge {{ $deltaBulanPct >= 0 ? 'text-bg-success' : 'text-bg-danger' }}">
                                    {{ $deltaBulanPct >= 0 ? '+'.$deltaBulanPct : $deltaBulanPct }}% vs bln lalu
                                </span>
                            @endif
                        </div>
                        <div class="fs-4 fw-bold">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</div>
                        <div class="small text-muted">{{ $transaksiBulanIni }} pesanan selesai</div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card shadow-sm h-100 border-0 rounded-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted small">Pengeluaran bulan ini</span>
                            <a href="{{ route('admin.pengeluaran.index') }}" class="small text-decoration-none">Kelola</a>
                        </div>
                        <div class="fs-4 fw-bold">Rp {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}</div>
                        <div class="small text-muted">
                            @if ($topPengeluaranBulanIni)
                                Terbesar: {{ $topPengeluaranBulanIni->kategori_pengeluaran }}
                            @else
                                Belum ada pengeluaran bulan ini
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card shadow-sm h-100 border-0 rounded-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted small">Selisih / Laba bulan ini</span>
                            <span class="badge {{ $selisihBulanIni < 0 ? 'text-bg-danger' : 'text-bg-success' }}">
                                {{ $selisihBulanIni < 0 ? 'Defisit' : 'Surplus' }}
                            </span>
                        </div>
                        <div class="fs-4 fw-bold {{ $selisihBulanIni < 0 ? 'text-danger' : 'text-success' }}">
                            Rp {{ number_format($selisihBulanIni, 0, ',', '.') }}
                        </div>
                        <div class="small text-muted">
                            @if ($marginBulanIni !== null)
                                Margin kotor: {{ $marginBulanIni }}%
                            @else
                                Belum ada pendapatan selesai
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="card shadow-sm h-100 border-0 rounded-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted small">Rata-rata / transaksi</span>
                            @if ($totalUlasan > 0)
                                <span class="badge text-bg-warning">&#9733; {{ $rataRataRating }} ({{ $totalUlasan }})</span>
                            @endif
                        </div>
                        <div class="fs-4 fw-bold">Rp {{ number_format($rataRataTransaksiBulanIni, 0, ',', '.') }}</div>
                        <div class="small text-muted">
                            Rata-rata nilai pesanan bulan ini
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sorotan Analisis Otomatis untuk Pemilik --}}
        @if (!empty($insightPemilik))
            <div class="card shadow-sm border-0 rounded-3 mb-4">
                <div class="card-body py-3">
                    <div class="fw-semibold small text-uppercase text-muted mb-2">Ringkasan Analisis Cepat</div>
                    <div class="row g-2">
                        @foreach ($insightPemilik as $item)
                            <div class="col-md-6">
                                <div class="d-flex align-items-start gap-2 small">
                                    <span class="badge rounded-pill text-bg-{{ $item['tipe'] }} mt-1">&bull;</span>
                                    <span>{{ $item['pesan'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        {{-- Baris 3: Grafik Penjualan Utama & Komposisi Kategori --}}
        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 rounded-3 h-100">
                    <div class="card-header bg-white border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 py-3">
                        <div>
                            <h5 class="mb-0 fw-semibold">Grafik Penjualan</h5>
                            <div class="small text-muted">
                                Periode {{ $labelPeriode }} ({{ $mulaiPeriode->format('d/m/Y') }} &ndash; {{ $selesaiPeriode->format('d/m/Y') }})
                            </div>
                        </div>
                        <div class="btn-group btn-group-sm" role="group" aria-label="Mode tampilan grafik">
                            <button type="button" class="btn btn-dark" data-chart-mode="keuangan">Penjualan vs Pengeluaran</button>
                            <button type="button" class="btn btn-outline-secondary" data-chart-mode="order">Omzet &amp; Jumlah Pesanan</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-2 text-center bg-light rounded-3 p-2 mb-3">
                            <div class="col-6 col-md-3">
                                <div class="text-muted small">Penjualan periode</div>
                                <div class="fw-bold text-success">Rp {{ number_format($penjualanPeriode, 0, ',', '.') }}</div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="text-muted small">Pengeluaran periode</div>
                                <div class="fw-bold text-danger">Rp {{ number_format($pengeluaranPeriode, 0, ',', '.') }}</div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="text-muted small">Rata-rata / hari</div>
                                <div class="fw-bold">Rp {{ number_format($rataRataHarianPeriode, 0, ',', '.') }}</div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="text-muted small">Hari tertinggi</div>
                                <div class="fw-bold">
                                    @if ($hariTerbaik)
                                        {{ $hariTerbaik['tanggal'] }}
                                        <span class="d-block fw-normal small text-muted">Rp {{ number_format($hariTerbaik['total'], 0, ',', '.') }}</span>
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="chart-wrap">
                            <canvas id="salesTrendChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0 rounded-3 h-100">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="mb-0 fw-semibold">Penjualan per Kategori</h5>
                        <div class="small text-muted">Kontribusi omzet ({{ $labelPeriode }})</div>
                    </div>
                    <div class="card-body d-flex flex-column">
                        @if ($penjualanPerKategori->isEmpty())
                            <div class="text-muted text-center my-auto py-5">
                                Belum ada penjualan selesai pada periode ini.
                            </div>
                        @else
                            <div class="chart-wrap-sm mb-3">
                                <canvas id="categorySalesChart"></canvas>
                            </div>
                            @php
                                $totalKatPenjualan = (float) $penjualanPerKategori->sum('total');
                                $warnaKategori = ['#198754', '#0d6efd', '#ffc107', '#0dcaf0', '#6f42c1', '#fd7e14'];
                            @endphp
                            <div class="d-flex flex-column gap-2 mt-auto">
                                @foreach ($penjualanPerKategori as $idx => $kat)
                                    @php
                                        $persenKat = $totalKatPenjualan > 0 ? round(((float) $kat->total / $totalKatPenjualan) * 100, 1) : 0;
                                        $warnaDot = $warnaKategori[$idx % count($warnaKategori)];
                                    @endphp
                                    <div class="d-flex justify-content-between align-items-center small">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="rounded-circle d-inline-block flex-shrink-0" style="width: 10px; height: 10px; background-color: {{ $warnaDot }};"></span>
                                            <span>
                                                <span class="fw-semibold">{{ $kat->nama_kategori }}</span>
                                                <span class="text-muted">({{ $kat->terjual }} porsi)</span>
                                            </span>
                                        </div>
                                        <div class="text-end text-nowrap">
                                            <span class="fw-semibold">Rp {{ number_format((float) $kat->total, 0, ',', '.') }}</span>
                                            <span class="text-muted ms-1">{{ $persenKat }}%</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Baris 4: Detail Analisis (Menu Terlaris, Rincian Pengeluaran, Status Pesanan & Ulasan) --}}
        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 rounded-3 h-100">
                    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                        <div>
                            <h6 class="mb-0 fw-semibold">Menu Terlaris</h6>
                            <div class="small text-muted">{{ $labelPeriode }}</div>
                        </div>
                        <a href="{{ route('admin.menu.index') }}" class="small text-decoration-none">Kelola Menu</a>
                    </div>
                    <div class="card-body">
                        @if ($menuTerlaris->isEmpty())
                            <p class="text-muted mb-0">Belum ada menu terjual pada periode ini.</p>
                        @else
                            @php $maxTerjual = max(1, (int) $menuTerlaris->max('terjual')); @endphp
                            <div class="d-flex flex-column gap-3">
                                @foreach ($menuTerlaris as $idx => $menu)
                                    @php $lebarBar = round(((int) $menu->terjual / $maxTerjual) * 100); @endphp
                                    <div>
                                        <div class="d-flex justify-content-between small mb-1">
                                            <span class="fw-semibold">{{ $idx + 1 }}. {{ $menu->nama_menu }}</span>
                                            <span><strong>{{ $menu->terjual }}</strong> porsi &middot; Rp {{ number_format((float) $menu->total, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar bg-primary" style="width: {{ $lebarBar }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0 rounded-3 h-100">
                    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                        <div>
                            <h6 class="mb-0 fw-semibold">Pengeluaran per Kategori</h6>
                            <div class="small text-muted">{{ $labelPeriode }}</div>
                        </div>
                        <a href="{{ route('admin.pengeluaran.index') }}" class="small text-decoration-none">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                        @if ($pengeluaranPerKategori->isEmpty())
                            <p class="text-muted mb-0">Tidak ada pengeluaran pada periode ini.</p>
                        @else
                            @php $totalKeluarPeriode = max(1, (float) $pengeluaranPerKategori->sum('total')); @endphp
                            <div class="d-flex flex-column gap-3">
                                @foreach ($pengeluaranPerKategori as $pos)
                                    @php $pctKeluar = round(((float) $pos->total / $totalKeluarPeriode) * 100, 1); @endphp
                                    <div>
                                        <div class="d-flex justify-content-between small mb-1">
                                            <span class="fw-semibold">{{ $pos->kategori_pengeluaran }}</span>
                                            <span>Rp {{ number_format((float) $pos->total, 0, ',', '.') }} <span class="text-muted">({{ $pctKeluar }}%)</span></span>
                                        </div>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar bg-danger" style="width: {{ $pctKeluar }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0 rounded-3 h-100">
                    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                        <div>
                            <h6 class="mb-0 fw-semibold">Status Pesanan &amp; Ulasan</h6>
                            <div class="small text-muted">Pantauan hari ini &amp; kepuasan tamu</div>
                        </div>
                        <a href="{{ route('admin.ulasan.index') }}" class="small text-decoration-none">Ulasan</a>
                    </div>
                    <div class="card-body d-flex flex-column gap-3">
                        <div>
                            <div class="small text-muted mb-2">Status pesanan hari ini</div>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach (StatusPesanan::LABEL as $kode => $labelStatus)
                                    @php $jmlStatus = (int) ($statusHariIni[$kode] ?? 0); @endphp
                                    <a href="{{ route('admin.pesanan.index', ['status' => $kode, 'tanggal' => today()->toDateString()]) }}"
                                       class="badge text-decoration-none {{ StatusPesanan::badge($kode) }} {{ $jmlStatus === 0 ? 'opacity-50' : '' }}">
                                        {{ $labelStatus }}: {{ $jmlStatus }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <hr class="my-1">

                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-muted">Ulasan terbaru</span>
                                @if ($totalUlasan > 0)
                                    <span class="small fw-semibold">&#9733; {{ $rataRataRating }} / 5 ({{ $totalUlasan }} ulasan)</span>
                                @endif
                            </div>
                            @forelse ($ulasanTerbaru as $ulasan)
                                <div class="border rounded-2 p-2 mb-2 bg-light small">
                                    <div class="d-flex justify-content-between">
                                        <strong>{{ $ulasan->nama_pengunjung }}</strong>
                                        <span class="text-warning fw-semibold">&#9733; {{ $ulasan->rating }}/5</span>
                                    </div>
                                    @if ($ulasan->komentar)
                                        <div class="text-muted text-truncate">{{ $ulasan->komentar }}</div>
                                    @endif
                                </div>
                            @empty
                                <div class="small text-muted">Belum ada ulasan pengunjung.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        {{-- Staf: Ringkasan Status Pesanan Hari Ini --}}
        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-2">
                <span class="fw-semibold small text-muted">Status pesanan hari ini:</span>
                <div class="d-flex flex-wrap gap-2">
                    @foreach (StatusPesanan::LABEL as $kode => $labelStatus)
                        <a href="{{ route('admin.pesanan.index', ['status' => $kode, 'tanggal' => today()->toDateString()]) }}"
                           class="badge text-decoration-none {{ StatusPesanan::badge($kode) }}">
                            {{ $labelStatus }}: {{ (int) ($statusHariIni[$kode] ?? 0) }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- Bahan Baku Menipis (Pemilik & Staf) --}}
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <div class="fw-semibold">
                Bahan baku menipis
                @if ($bahanMenipis->isNotEmpty())
                    <span class="badge text-bg-danger ms-1">{{ $bahanMenipis->count() }}</span>
                @endif
            </div>
            <a href="{{ route('admin.stok-masuk.index') }}" class="btn btn-sm btn-outline-secondary">Catat Stok Masuk</a>
        </div>
        @if ($bahanMenipis->isEmpty())
            <div class="card-body text-muted">Semua stok masih aman.</div>
        @else
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead class="table-light">
                        <tr><th>Bahan</th><th>Sisa</th><th>Minimum</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($bahanMenipis as $b)
                        <tr>
                            <td>{{ $b->nama_bahan }}</td>
                            <td class="text-danger fw-semibold">{{ rtrim(rtrim($b->stok, '0'), '.') ?: 0 }} {{ $b->satuan }}</td>
                            <td>{{ rtrim(rtrim($b->stok_minimum, '0'), '.') ?: 0 }} {{ $b->satuan }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

@if (auth()->user()->isPemilik())
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            if (typeof Chart === 'undefined') {
                return;
            }

            const trendData = @json($chartTrend);
            const categoryLabels = @json($penjualanPerKategori->pluck('nama_kategori')->values());
            const categoryTotals = @json($penjualanPerKategori->pluck('total')->map(fn ($v) => (float) $v)->values());

            const formatRupiah = (angka) => 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(angka || 0));

            const salesCanvas = document.getElementById('salesTrendChart');
            let salesChart = null;

            const buildSalesDatasets = (mode) => {
                if (mode === 'order') {
                    return {
                        datasets: [
                            {
                                type: 'bar',
                                label: 'Penjualan (Rp)',
                                data: trendData.penjualan,
                                backgroundColor: 'rgba(25, 135, 84, 0.78)',
                                borderColor: '#198754',
                                borderWidth: 1,
                                borderRadius: 6,
                                yAxisID: 'y',
                                order: 2
                            },
                            {
                                type: 'line',
                                label: 'Jumlah Pesanan',
                                data: trendData.jumlahPesanan,
                                borderColor: '#0d6efd',
                                backgroundColor: 'rgba(13, 110, 253, 0.15)',
                                borderWidth: 2.5,
                                tension: 0.3,
                                pointRadius: 4,
                                yAxisID: 'y1',
                                order: 1
                            }
                        ],
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { callback: (val) => formatRupiah(val) }
                            },
                            y1: {
                                beginAtZero: true,
                                position: 'right',
                                grid: { drawOnChartArea: false },
                                ticks: { precision: 0, callback: (val) => val + ' order' }
                            }
                        }
                    };
                }

                return {
                    datasets: [
                        {
                            type: 'bar',
                            label: 'Penjualan (Rp)',
                            data: trendData.penjualan,
                            backgroundColor: 'rgba(25, 135, 84, 0.78)',
                            borderColor: '#198754',
                            borderWidth: 1,
                            borderRadius: 6,
                            yAxisID: 'y'
                        },
                        {
                            type: 'bar',
                            label: 'Pengeluaran (Rp)',
                            data: trendData.pengeluaran,
                            backgroundColor: 'rgba(220, 53, 69, 0.68)',
                            borderColor: '#dc3545',
                            borderWidth: 1,
                            borderRadius: 6,
                            yAxisID: 'y'
                        }
                    ],
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { callback: (val) => formatRupiah(val) }
                        }
                    }
                };
            };

            const renderSalesChart = (mode) => {
                if (!salesCanvas) return;
                const config = buildSalesDatasets(mode);

                if (salesChart) {
                    salesChart.destroy();
                }

                salesChart = new Chart(salesCanvas, {
                    data: {
                        labels: trendData.labels,
                        datasets: config.datasets
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { position: 'top' },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => {
                                        const label = ctx.dataset.label || '';
                                        if (ctx.dataset.yAxisID === 'y1') {
                                            return label + ': ' + ctx.parsed.y + ' pesanan';
                                        }
                                        return label + ': ' + formatRupiah(ctx.parsed.y);
                                    },
                                    afterBody: (items) => {
                                        if (mode !== 'keuangan' || !items.length) return '';
                                        const idx = items[0].dataIndex;
                                        const orderCount = trendData.jumlahPesanan[idx] ?? 0;
                                        return 'Pesanan selesai: ' + orderCount;
                                    }
                                }
                            }
                        },
                        scales: config.scales
                    }
                });
            };

            renderSalesChart('keuangan');

            document.querySelectorAll('[data-chart-mode]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('[data-chart-mode]').forEach((other) => {
                        other.classList.remove('btn-dark');
                        other.classList.add('btn-outline-secondary');
                    });
                    btn.classList.remove('btn-outline-secondary');
                    btn.classList.add('btn-dark');
                    renderSalesChart(btn.dataset.chartMode);
                });
            });

            const categoryCanvas = document.getElementById('categorySalesChart');
            if (categoryCanvas && categoryLabels.length > 0) {
                new Chart(categoryCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: categoryLabels,
                        datasets: [{
                            data: categoryTotals,
                            backgroundColor: [
                                '#198754',
                                '#0d6efd',
                                '#ffc107',
                                '#0dcaf0',
                                '#6f42c1',
                                '#fd7e14'
                            ],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '62%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => ctx.label + ': ' + formatRupiah(ctx.parsed)
                                }
                            }
                        }
                    }
                });
            }
        })();
    </script>
    @endpush
@endif
