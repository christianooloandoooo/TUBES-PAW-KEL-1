@extends('layouts.admin')
@section('title', 'Kelola Pengguna')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Kelola Pengguna</h3>
        <a href="{{ route('admin.pengguna.create') }}" class="btn btn-danger">+ Tambah Pengguna</a>
    </div>
    <div class="card shadow-sm">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>No</th><th>Nama</th><th>Email</th><th>No HP</th><th>Role</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            @foreach ($users as $u)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->no_hp ?? '-' }}</td>
                    <td><span class="badge {{ $u->role === 'pemilik' ? 'bg-danger' : 'bg-secondary' }}">{{ ucfirst($u->role) }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('admin.pengguna.edit', $u) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="POST" action="{{ route('admin.pengguna.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
