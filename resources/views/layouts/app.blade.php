<ul class="nav flex-column mb-3">
    <li class="nav-item">
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('items.index') }}" class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}">
            <i class="bi bi-box2-fill"></i><span>Data Barang</span>
        </a>
    </li>
    <li class="nav-item">
        <span class="nav-link nav-soon"><i class="bi bi-box-arrow-in-down"></i><span>Barang Masuk</span><em class="soon-tag">Segera</em></span>
    </li>
    <li class="nav-item">
        <span class="nav-link nav-soon"><i class="bi bi-box-arrow-up"></i><span>Barang Keluar</span><em class="soon-tag">Segera</em></span>
    </li>
    <li class="nav-item">
        <span class="nav-link nav-soon"><i class="bi bi-file-earmark-bar-graph"></i><span>Laporan</span><em class="soon-tag">Segera</em></span>
    </li>
    @if($user->role === 'admin')
        <li class="nav-item">
            <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags-fill"></i><span>Kategori Barang</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i><span>Manajemen User</span>
            </a>
        </li>
    @endif

</ul>

