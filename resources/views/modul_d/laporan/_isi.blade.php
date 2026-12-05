<div class="mb-3">
    @if ($dari || $sampai)
        <p class="text-muted mb-1">
            Periode: <strong>{{ $dari ?: 'Awal' }}</strong> s/d <strong>{{ $sampai ?: 'Sekarang' }}</strong>
        </p>
    @endif
    <p class="mb-0">
        <strong>Total Pengeluaran:</strong> Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
    </p>
</div>

<h6 class="mt-3">Bahan Baku Menipis</h6>
<table class="table table-bordered table-sm mb-3">
    <thead>
        <tr>
            <th>Bahan Baku</th>
            <th>Stok Tersedia</th>
            <th>Batas Minimum</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($bahanMenipis as $b)
            <tr>
                <td>{{ $b->nama_bahan }}</td>
                <td>{{ number_format($b->stok_tersedia, 2) }} {{ $b->satuan }}</td>
                <td>{{ number_format($b->batas_minimum, 2) }} {{ $b->satuan }}</td>
            </tr>
        @empty
            <tr><td colspan="3" class="text-center text-muted">Tidak ada bahan baku menipis.</td></tr>
        @endforelse
    </tbody>
</table>

<h6 class="mt-3">Riwayat Stok Masuk</h6>
<table class="table table-bordered table-sm mb-3">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Bahan Baku</th>
            <th>Jumlah</th>
            <th>Harga Satuan</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($stokMasuk as $m)
            <tr>
                <td>{{ \Illuminate\Support\Carbon::parse($m->tanggal_masuk)->format('Y-m-d') }}</td>
                <td>{{ $m->bahanBaku->nama_bahan ?? '-' }}</td>
                <td>+{{ number_format($m->jumlah, 2) }}</td>
                <td>Rp {{ number_format($m->harga_satuan, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">Tidak ada transaksi stok masuk.</td></tr>
        @endforelse
    </tbody>
</table>

<h6 class="mt-3">Riwayat Stok Keluar</h6>
<table class="table table-bordered table-sm mb-3">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Bahan Baku</th>
            <th>Jumlah</th>
            <th>Keperluan</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($stokKeluar as $k)
            <tr>
                <td>{{ \Illuminate\Support\Carbon::parse($k->tanggal_keluar)->format('Y-m-d') }}</td>
                <td>{{ $k->bahanBaku->nama_bahan ?? '-' }}</td>
                <td>-{{ number_format($k->jumlah, 2) }}</td>
                <td>{{ $k->keperluan ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">Tidak ada transaksi stok keluar.</td></tr>
        @endforelse
    </tbody>
</table>

<h6 class="mt-3">Rekap Pengeluaran Operasional</h6>
<table class="table table-bordered table-sm mb-3">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Judul Pengeluaran</th>
            <th>Kategori</th>
            <th>Nominal</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($pengeluaran as $p)
            <tr>
                <td>{{ \Illuminate\Support\Carbon::parse($p->tanggal_pengeluaran)->format('Y-m-d') }}</td>
                <td>{{ $p->judul_pengeluaran }}</td>
                <td>{{ $p->kategori }}</td>
                <td>Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">Tidak ada data pengeluaran.</td></tr>
        @endforelse
    </tbody>
</table>