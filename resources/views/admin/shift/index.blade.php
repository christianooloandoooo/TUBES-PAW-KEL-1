@extends('layouts.admin')
@section('title', 'Kelola Shift')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Kelola Shift</h3>
        <a href="{{ route('admin.shift.create') }}" class="btn btn-danger">+ Tambah Shift</a>
    </div>
    <div class="card shadow-sm">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>No</th><th>Nama Shift</th><th>Jam Mulai</th><th>Jam Selesai</th><th>Dipakai</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($daftar as $s)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $s->nama_shift }}</td>
                    <td>{{ substr($s->jam_mulai, 0, 5) }}</td>
                    <td>{{ substr($s->jam_selesai, 0, 5) }}</td>
                    <td>{{ $s->presensi_count }}x</td>
                    <td class="text-end">
                        <a href="{{ route('admin.shift.edit', $s) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="POST" action="{{ route('admin.shift.destroy', $s) }}" class="d-inline" onsubmit="return confirm('Hapus shift ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada shift.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
