<li class="text-uppercase small text-secondary mt-3 px-2">Stok & Keuangan</li>
<li><a class="nav-link {{ request()->routeIs('admin.bahan.*') ? 'active' : '' }}" href="{{ route('admin.bahan.index') }}">Bahan Baku</a></li>
<li><a class="nav-link {{ request()->routeIs('admin.stok-masuk.*') ? 'active' : '' }}" href="{{ route('admin.stok-masuk.index') }}">Stok Masuk</a></li>
<li><a class="nav-link {{ request()->routeIs('admin.stok-keluar.*') ? 'active' : '' }}" href="{{ route('admin.stok-keluar.index') }}">Stok Keluar</a></li>
@if (auth()->user()->isPemilik())
    <li><a class="nav-link {{ request()->routeIs('admin.pengeluaran.*') ? 'active' : '' }}" href="{{ route('admin.pengeluaran.index') }}">Pengeluaran</a></li>
    <li><a class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}" href="{{ route('admin.laporan.index') }}">Laporan</a></li>
@endif
