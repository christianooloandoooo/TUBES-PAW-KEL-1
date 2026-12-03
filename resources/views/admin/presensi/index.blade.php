@extends('layouts.admin')
@section('title', 'Data Presensi')
@php
    $badge = ['hadir' => 'bg-success', 'izin' => 'bg-info text-dark', 'sakit' => 'bg-warning text-dark', 'alpa' => 'bg-danger'];
@endphp
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Data Presensi</h3>
        <div>
            <a href="{{ route('admin.presensi.rekap') }}" class="btn btn-outline-secondary">Rekap Bulanan</a>
            <a href="{{ route('admin.presensi.create') }}" class="btn btn-danger">+ Input Presensi</a>
        </div>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-2"><input type="date" name="dari" value="{{ request('dari') }}" class="form-control" title="Dari tanggal"></div>
        <div class="col-md-2"><input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control" title="Sampai tanggal"></div>
        <div class="col-md-3">
            <select name="user" class="form-select">
                <option value="">Semua pengguna</option>
                @foreach ($daftarUser as $u)
                    <option value="{{ $u->id }}" @selected(request('user') == $u->id)>{{ $u->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach ($daftarStatus as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-secondary">Filter</button>
            <a href="{{ route('admin.presensi.index') }}" class="btn btn-link">Reset</a>
        </div>
    </form>

    <div class="card shadow-sm">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Tanggal</th><th>Nama</th><th>Shift</th><th>Masuk</th><th>Pulang</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($daftar as $p)
                <tr>
                    <td>{{ $p->tanggal->format('d-m-Y') }}</td>
                    <td>{{ $p->user->name }}</td>
                    <td>{{ $p->shift->nama_shift }}</td>
                    <td>{{ $p->jam_masuk ? substr($p->jam_masuk, 0, 5) : '-' }}</td>
                    <td>{{ $p->jam_pulang ? substr($p->jam_pulang, 0, 5) : '-' }}</td>
                    <td><span class="badge {{ $badge[$p->status_kehadiran] ?? 'bg-secondary' }}">{{ ucfirst($p->status_kehadiran) }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('admin.presensi.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="POST" action="{{ route('admin.presensi.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus data presensi ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data presensi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $daftar->links('pagination::bootstrap-5') }}</div>
@endsection
