<li class="nav-item"><a class="nav-link {{ request()->routeIs('reservasi.*') ? 'active' : '' }}" href="{{ route('reservasi.create') }}">Reservasi</a></li>
<li class="nav-item"><a class="nav-link {{ request()->routeIs('ulasan.*') ? 'active' : '' }}" href="{{ route('ulasan.index') }}">Ulasan</a></li>
