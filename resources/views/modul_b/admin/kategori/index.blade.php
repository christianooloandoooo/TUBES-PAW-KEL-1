@extends('layouts.admin')
@section('title', 'Kategori menu')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Kategori menu</h3>
        <a href="{{ route('admin.kategori-menu.create') }}" class="btn btn-danger">+ Tambah kategori</a>
    </div>
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr><th>No</th><th>Nama kategori</th><th>Deskripsi</th><th>Jumlah menu</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                @forelse ($daftar as $k)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $k->nama_kategori }}</td>
                        <td>{{ $k->deskripsi ?? '-' }}</td>
                        <td>{{ $k->menu_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.kategori-menu.edit', $k) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('admin.kategori-menu.destroy', $k) }}" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada kategori. Tambahkan kategori pertama sebelum membuat menu.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
