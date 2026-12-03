<li><a class="nav-link {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}" href="{{ route('admin.pesanan.index') }}">Pesanan</a></li>
<li><a class="nav-link {{ request()->routeIs('admin.qr.*') ? 'active' : '' }}" href="{{ route('admin.qr.index') }}">QR code</a></li>
@if (auth()->user()->isPemilik())
    <li><a class="nav-link {{ request()->routeIs('admin.menu.*') ? 'active' : '' }}" href="{{ route('admin.menu.index') }}">Menu</a></li>
    <li><a class="nav-link {{ request()->routeIs('admin.kategori-menu.*') ? 'active' : '' }}" href="{{ route('admin.kategori-menu.index') }}">Kategori menu</a></li>
@endif
