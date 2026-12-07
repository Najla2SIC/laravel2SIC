<aside class="noona-sidebar">
    <div>
        {{-- Brand Logo Noona --}}
        <div class="px-2 mb-4">
            <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-dark">
                <div class="font-serif-noona fs-2 lh-1">noona.</div>
                <div style="font-size: 0.62rem; letter-spacing: 0.14em; color: #7A736B; margin-top: 2px;">SALON BY CORTIS</div>
            </a>
        </div>

        {{-- Menu Sidebar --}}
        <div class="noona-nav-label">RUANG PENGELOLA</div>
        <nav class="nav flex-column">
            <a href="{{ route('admin.dashboard') }}" class="noona-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span><i class="bi bi-grid me-2"></i> Dashboard</span>
            </a>

            <a href="{{ route('admin.verifikasi.index') }}" class="noona-nav-link {{ request()->routeIs('admin.verifikasi.*') ? 'active' : '' }}">
                <span><i class="bi bi-credit-card me-2"></i> Pembayaran</span>
                @if(isset($menungguVerifikasi) && $menungguVerifikasi > 0)
                    <span class="badge rounded-pill" style="background-color: #F5C6D0; color: #1E1C1A; font-size: 0.7rem;">{{ $menungguVerifikasi }}</span>
                @endif
            </a>

            <a href="{{ route('admin.layanan.index') }}" class="noona-nav-link {{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}">
                <span><i class="bi bi-scissors me-2"></i> Layanan</span>
            </a>

            <a href="{{ route('admin.addon.index') }}" class="noona-nav-link {{ request()->routeIs('admin.addon.*') ? 'active' : '' }}">
                <span><i class="bi bi-plus-circle me-2"></i> Add-on</span>
            </a>

            <a href="{{ route('admin.stylist.index') }}" class="noona-nav-link {{ request()->routeIs('admin.stylist.*') ? 'active' : '' }}">
                <span><i class="bi bi-people me-2"></i> Stylist</span>
            </a>

            <a href="{{ route('admin.ulasan.index') }}" class="noona-nav-link {{ request()->routeIs('admin.ulasan.*') ? 'active' : '' }}">
                <span><i class="bi bi-chat-left-text me-2"></i> Ulasan</span>
            </a>

            <a href="{{ route('admin.laporan.index') }}" class="noona-nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                <span><i class="bi bi-bar-chart-line me-2"></i> Laporan</span>
            </a>
        </nav>
    </div>

    {{-- Profil Admin di Bawah --}}
    <div class="pt-3 border-top" style="border-color: #E8E2D9 !important;">
        <div class="d-flex align-items-center gap-2 px-2 mb-2">
            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                 style="width: 34px; height: 34px; background-color: #F5C6D0; color: #1E1C1A; font-size: 0.78rem;">
                AD
            </div>
            <div class="lh-sm overflow-hidden">
                <div class="fw-semibold text-truncate" style="font-size: 0.82rem;">Admin</div>
                <div class="text-muted" style="font-size: 0.72rem;">Administrator</div>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="px-1">
            @csrf
            <button type="submit" class="btn btn-link text-decoration-none text-muted p-1 d-flex align-items-center gap-2" style="font-size: 0.8rem;">
                <i class="bi bi-box-arrow-left"></i> Keluar dari akun
            </button>
        </form>
    </div>
</aside>