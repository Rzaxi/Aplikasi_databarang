<div class="sidebar">
    <div class="sidebar-header">
        <i class="bi bi-box-seam-fill"></i>
        <h3>Gudang Material</h3>
    </div>
    
    <div class="sidebar-menu">
        @php $user = session('user'); @endphp
        <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-fill"></i> Dashboard
        </a>

        @if($user && in_array($user['role'], ['administrator', 'admin_gudang']))
        <div class="menu-category">MASTER</div>
        <a href="{{ route('barang.index') }}" class="menu-item {{ request()->routeIs('barang.*') ? 'active' : '' }}">
            <i class="bi bi-box2-fill"></i> Barang
        </a>
        @endif

        @if($user && in_array($user['role'], ['administrator', 'admin_gudang']))
        <div class="menu-category">TRANSAKSI</div>
        <a href="{{ route('stok.masuk') }}" class="menu-item {{ request()->routeIs('stok.masuk') || request()->routeIs('stok.create.masuk') ? 'active' : '' }}">
            <i class="bi bi-arrow-bar-right"></i> Barang Masuk
        </a>
        <a href="{{ route('stok.keluar') }}" class="menu-item {{ request()->routeIs('stok.keluar') ? 'active' : '' }}">
            <i class="bi bi-arrow-bar-right"></i> Barang Keluar
        </a>
        @endif

        @if($user && in_array($user['role'], ['administrator', 'kepala_gudang']))
        <div class="menu-category">LAPORAN</div>
        <a href="{{ route('laporan.stok') }}" class="menu-item {{ request()->routeIs('laporan.stok') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i> Laporan Stok
        </a>
        <a href="{{ route('laporan.masuk') }}" class="menu-item {{ request()->routeIs('laporan.masuk') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-arrow-down"></i> Laporan Barang Masuk
        </a>
        <a href="{{ route('laporan.keluar') }}" class="menu-item {{ request()->routeIs('laporan.keluar') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-arrow-up"></i> Laporan Barang Keluar
        </a>
        @endif

        <div class="menu-category">BANTUAN</div>
        <a href="{{ route('bantuan.tentang') }}" class="menu-item {{ request()->routeIs('bantuan.tentang') ? 'active' : '' }}">
            <i class="bi bi-info-circle-fill"></i> Tentang Aplikasi
        </a>

        @if($user && $user['role'] === 'administrator')
        <div class="menu-category">PENGATURAN</div>
        <a href="{{ route('users.index') }}" class="menu-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i> Management User
        </a>
        @endif
    </div>
</div>
