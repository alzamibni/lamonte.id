<aside class="dashboard-sidebar" aria-label="Navigasi utama">
    <div class="sidebar-brand">
        <img src="{{ asset('images/lamonte-logo-transparent.png') }}" alt="Logo Lamonte">
        <span>LAMONTE.ID</span>
    </div>

    <p class="sidebar-section-label">MENU UTAMA</p>
    <nav class="sidebar-nav">
        <a class="sidebar-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></svg>
            <span>Dashboard</span>
        </a>
        <a class="sidebar-link {{ request()->routeIs('products.*') ? 'is-active' : '' }}" href="{{ route('products.index') }}" @if(request()->routeIs('products.*')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z"/><path d="m4.5 7.8 7.5 4.3 7.5-4.3M12 12v8.5"/></svg>
            <span>Katalog Produk</span>
        </a>
        <a class="sidebar-link {{ request()->routeIs('reports.stock') ? 'is-active' : '' }}" href="{{ route('reports.stock') }}" @if(request()->routeIs('reports.stock')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19.5V11m5 8.5V5m5 14.5v-6m5 6V8"/><path d="M2.5 20.5h19"/></svg>
            <span>Laporan Stok</span>
        </a>
        <a class="sidebar-link {{ request()->routeIs('stock-movements.index') ? 'is-active' : '' }}" href="{{ route('stock-movements.index') }}" @if(request()->routeIs('stock-movements.index')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h13.5a3.5 3.5 0 0 1 0 7H6"/><path d="m9 3-5 4 5 4m6 3-5 4 5 4"/></svg>
            <span>Riwayat Stok</span>
        </a>
        <a class="sidebar-link {{ request()->routeIs('product-histories.*') ? 'is-active' : '' }}" href="{{ route('product-histories.index') }}" @if(request()->routeIs('product-histories.*')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4z"/><path d="M8 9h8M8 13h5M8 16h3"/><path d="M7 2.5v5M17 2.5v5"/></svg>
            <span>Histori Produk</span>
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div class="sidebar-note"><span aria-hidden="true">🌼</span><div><strong>Koleksi Lamonte</strong><small>Kelola dengan ceria</small></div></div>
        <a class="sidebar-link {{ request()->routeIs('account.profile.*', 'account.password.*') ? 'is-active' : '' }}" href="{{ route('account.profile.edit') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c.4-3.4 3.2-5.5 7-5.5s6.6 2.1 7 5.5"/></svg>
            <span>Akun</span>
        </a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="sidebar-link sidebar-logout" type="submit">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 4H5.5A1.5 1.5 0 0 0 4 5.5v13A1.5 1.5 0 0 0 5.5 20H10"/><path d="M14 16l4-4-4-4m4 4H9"/></svg>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
