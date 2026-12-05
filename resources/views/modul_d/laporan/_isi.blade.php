<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="card"><div class="card-body"><div class="text-muted small">Pesanan selesai</div><div class="fs-4 fw-bold">{{ $jumlahPesanan }}</div></div></div></div>
    <div class="col-6 col-lg-3"><div class="card"><div class="card-body"><div class="text-muted small">Total penjualan</div><div class="fs-4 fw-bold">Rp {{ number_format($penjualan, 0, ',', '.') }}</div></div></div></div>
    <div class="col-6 col-lg-3"><div class="card"><div class="card-body"><div class="text-muted small">Total pengeluaran</div><div class="fs-4 fw-bold">Rp {{ number_format($pengeluaran, 0, ',', '.') }}</div></div></div></div>
    <div class="col-6 col-lg-3"><div class="card"><div class="card-body"><div class="text-muted small">Laba kotor</div><div class="fs-4 fw-bold {{ $laba < 0 ? 'text-danger' : 'text-success' }}">Rp {{ number_format($laba, 0, ',', '.') }}</div></div></div></div>
</div>
<div class="row g-4">
    <div class="col-lg-4">
        <h5>Penjualan per hari</h5>
        <table class="table table-sm table-bordered bg-white">
            <thead class="table-light"><tr><th>Tanggal</th><th>Pesanan</th><th class="text-end">Penjualan</th></tr></thead>
            <tbody>
            @forelse ($perHari as $r)
                <tr><td>{{ \Carbon\Carbon::parse($r->tgl)->format('d-m-Y') }}</td><td>{{ $r->jumlah }}</td><td class="text-end">Rp {{ number_format($r->total, 0, ',', '.') }}</td></tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted">Tidak ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="col-lg-4">
        <h5>Menu terlaris</h5>
        <table class="table table-sm table-bordered bg-white">
            <thead class="table-light"><tr><th>Menu</th><th>Terjual</th><th class="text-end">Penjualan</th></tr></thead>
            <tbody>
            @forelse ($menuLaris as $r)
                <tr><td>{{ $r->nama_menu }}</td><td>{{ $r->terjual }}</td><td class="text-end">Rp {{ number_format($r->total, 0, ',', '.') }}</td></tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted">Tidak ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="col-lg-4">
        <h5>Pengeluaran per kategori</h5>
        <table class="table table-sm table-bordered bg-white">
            <thead class="table-light"><tr><th>Kategori</th><th class="text-end">Total</th></tr></thead>
            <tbody>
            @forelse ($perKategori as $r)
                <tr><td>{{ $r->kategori_pengeluaran }}</td><td class="text-end">Rp {{ number_format($r->total, 0, ',', '.') }}</td></tr>
            @empty
                <tr><td colspan="2" class="text-center text-muted">Tidak ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
