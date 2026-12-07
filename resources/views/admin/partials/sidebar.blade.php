<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">⚡</div>
        <div class="brand-name">EVChargeHub</div>
    </div>

    <div class="sidebar-content">

        <div class="menu-title">Menu Utama</div>

        <a href="{{ route('admin.dashboard') }}"
           class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="menu-icon">🏠</span>
            <span>Dashboard</span>
        </a>

        <div class="menu-title">Manajemen</div>

        <a href="{{ route('admin.users.index') }}"
           class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <span class="menu-icon">👥</span>
            <span>Kelola Pengguna</span>
        </a>

        <a href="{{ route('admin.operators.index') }}"
           class="menu-item {{ request()->routeIs('admin.operators.*') ? 'active' : '' }}">
            <span class="menu-icon">👨‍💼</span>
            <span>Kelola Operator</span>
        </a>

        <a href="{{ route('admin.charging-stations.index') }}"
           class="menu-item {{ request()->routeIs('admin.charging-stations.*') ? 'active' : '' }}">
            <span class="menu-icon">📍</span>
            <span>Charging Station</span>
        </a>

        <a href="{{ route('admin.chargers.index') }}"
           class="menu-item {{ request()->routeIs('admin.chargers.*') ? 'active' : '' }}">
            <span class="menu-icon">🔌</span>
            <span>Kelola Charger</span>
        </a>

        <div class="menu-title">Operasional</div>

        <a href="#" class="menu-item">
            <span class="menu-icon">⚡</span>
            <span>Monitoring Charging</span>
        </a>

        <div class="menu-title">Laporan & Transaksi</div>

        <a href="#" class="menu-item">
            <span class="menu-icon">📊</span>
            <span>Laporan</span>
        </a>

        <a href="{{ Route::has('admin.tariffs.index') ? route('admin.tariffs.index') : route('admin.charging-stations.index') }}"
           class="menu-item {{ request()->routeIs('admin.tariffs.*') ? 'active' : '' }}">
            <span class="menu-icon">💰</span>
            <span>Tarif per Station</span>
        </a>

        <a href="#" class="menu-item">
            <span class="menu-icon">💳</span>
            <span>Refund Pembayaran</span>
        </a>

        <div class="menu-title">Komunikasi</div>

        <a href="{{ Route::has('admin.reviews.index') ? route('admin.reviews.index') : '#' }}"
           class="menu-item {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
            <span class="menu-icon">⭐</span>
            <span>Ulasan & Feedback</span>
        </a>

        <a href="#" class="menu-item">
            <span class="menu-icon">🎁</span>
            <span>Promosi</span>
        </a>

        <div class="menu-title">Sistem</div>

        <a href="#" class="menu-item">
            <span class="menu-icon">🔐</span>
            <span>Hak Akses</span>
        </a>

        <a href="{{ Route::has('admin.audit-logs.index') ? route('admin.audit-logs.index') : '#' }}"
           class="menu-item {{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}">
            <span class="menu-icon">🛡️</span>
            <span>Audit Log</span>
        </a>

        <div class="sidebar-divider"></div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="menu-item logout">
                <span class="menu-icon">🚪</span>
                <span>Logout</span>
            </button>
        </form>

    </div>
</aside>
