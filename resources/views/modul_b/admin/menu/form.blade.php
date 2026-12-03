@extends('layouts.admin')
@php $edit = $menu->exists; @endphp
@section('title', $edit ? 'Edit menu' : 'Tambah menu')
@section('content')
    <h3 class="mb-3">{{ $edit ? 'Edit' : 'Tambah' }} menu</h3>
    @include('modul_b._errors')

    @if ($daftarKategori->isEmpty())
        <div class="alert alert-warning">
            Belum ada kategori. <a href="{{ route('admin.kategori-menu.create') }}">Tambah kategori</a> dulu supaya menu bisa dikelompokkan.
        </div>
    @endif

    <div class="card shadow-sm" style="max-width: 640px">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data" action="{{ $edit ? route('admin.menu.update', $menu) : route('admin.menu.store') }}">
                @csrf
                @if ($edit) @method('PUT') @endif

                <div class="mb-3">
                    <label class="form-label" for="nama_menu">Nama menu</label>
                    <input id="nama_menu" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu) }}" class="form-control @error('nama_menu') is-invalid @enderror" maxlength="150" required>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-6 mb-3">
                        <label class="form-label" for="kategori_menu_id">Kategori</label>
                        <select id="kategori_menu_id" name="kategori_menu_id" class="form-select @error('kategori_menu_id') is-invalid @enderror" required>
                            <option value="">Pilih kategori</option>
                            @foreach ($daftarKategori as $k)
                                <option value="{{ $k->id }}" @selected((string) old('kategori_menu_id', $menu->kategori_menu_id) === (string) $k->id)>{{ $k->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <label class="form-label" for="harga">Harga (Rp)</label>
                        <input id="harga" type="number" name="harga" min="0" step="500" value="{{ old('harga', $menu->harga !== null ? (int) $menu->harga : '') }}" class="form-control @error('harga') is-invalid @enderror" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="deskripsi">Deskripsi (boleh kosong)</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror" maxlength="1000">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="status_menu">Status</label>
                    <select id="status_menu" name="status_menu" class="form-select">
                        @foreach (['tersedia' => 'Tersedia', 'habis' => 'Habis'] as $v => $l)
                            <option value="{{ $v }}" @selected(old('status_menu', $menu->status_menu ?? 'tersedia') === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="foto">Foto (JPG, PNG, atau WEBP, maksimal 2 MB)</label>
                    @if ($edit && $menu->foto)
                        <div class="mb-2">
                            <img src="{{ asset('storage/'.$menu->foto) }}" alt="Foto {{ $menu->nama_menu }}" class="rounded" style="height:96px;object-fit:cover">
                        </div>
                    @endif
                    <input id="foto" type="file" name="foto" accept="image/jpeg,image/png,image/webp" class="form-control @error('foto') is-invalid @enderror">
                    @if ($edit && $menu->foto)
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="hapus_foto" value="1" id="hapus_foto">
                            <label class="form-check-label" for="hapus_foto">Hapus foto saat ini</label>
                        </div>
                    @endif
                </div>

                <button class="btn btn-danger">Simpan menu</button>
                <a href="{{ route('admin.menu.index') }}" class="btn btn-link">Batal</a>
            </form>
        </div>
    </div>
@endsection
