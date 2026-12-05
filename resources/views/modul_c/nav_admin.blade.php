<li><a class="nav-link {{ request()->routeIs('admin.reservasi.*') ? 'active' : '' }}" href="{{ route('admin.reservasi.index') }}">Reservasi</a></li>
<li><a class="nav-link {{ request()->routeIs('admin.meja.*') ? 'active' : '' }}" href="{{ route('admin.meja.index') }}">Meja</a></li>
<li><a class="nav-link {{ request()->routeIs('admin.ulasan.*') ? 'active' : '' }}" href="{{ route('admin.ulasan.index') }}">Ulasan</a></li>
