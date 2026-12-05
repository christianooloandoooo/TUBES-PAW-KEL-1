@extends('layouts.admin')
@section('title', 'Ulasan')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Ulasan Pengunjung</h3>
        <div class="text-muted">Rata-rata <strong>{{ $rataRata }}</strong> / 5 dari {{ $total }} ulasan</div>
    </div>
    <form method="GET" class="row g-2 mb-3" style="max-width: 360px">
        <div class="col">
            <select name="rating" class="form-select">
                <option value="">Semua rating</option>
                @for ($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" @selected((int) request('rating') === $i)>{{ $i }} bintang</option>
                @endfor
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-secondary">Filter</button></div>
    </form>
    <div class="card shadow-sm">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light"><tr><th>Tanggal</th><th>Nama</th><th>Rating</th><th>Komentar</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($daftar as $u)
                <tr>
                    <td>{{ $u->tanggal_ulasan->format('d-m-Y') }}</td>
                    <td>{{ $u->nama_pengunjung }}</td>
                    <td class="text-warning">{{ str_repeat('★', $u->rating) }}<span class="text-muted">{{ str_repeat('★', 5 - $u->rating) }}</span></td>
                    <td>{{ $u->komentar ?: '-' }}</td>
                    <td class="text-end">
                        @if (auth()->user()->isPemilik())
                            <form method="POST" action="{{ route('admin.ulasan.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Hapus ulasan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada ulasan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $daftar->links('pagination::bootstrap-5') }}</div>
@endsection
