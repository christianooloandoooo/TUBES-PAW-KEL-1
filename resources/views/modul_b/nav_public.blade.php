<li class="nav-item"><a class="nav-link {{ request()->routeIs('menu.index') ? 'active' : '' }}" href="{{ route('menu.index') }}">Menu</a></li>
<li class="nav-item"><a class="nav-link {{ request()->routeIs('pesan.*') ? 'active' : '' }}" href="{{ route('pesan.create') }}">Pesan</a></li>
