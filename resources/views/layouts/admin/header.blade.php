<header class="noona-topbar">
    {{-- Kotak Search Kiri Atas Gaya Modul 8 --}}
    <form method="GET" action="{{ url()->current() }}" class="d-flex align-items-center" style="width: 280px;">
        <div class="input-group input-group-sm">
            <span class="input-group-text bg-white border-end-0 text-muted" style="border-color: #E8E2D9;"><i class="bi bi-search"></i></span>
            <input type="text" name="search" class="form-control border-start-0" style="border-color: #E8E2D9;" placeholder="Search" value="{{ request('search') }}">
        </div>
    </form>

    {{-- Lonceng Notifikasi & Profil "Admin" Kanan Atas --}}
    <div class="d-flex align-items-center gap-3">
        <a href="{{ route('admin.verifikasi.index') }}" class="text-dark position-relative">
            <i class="bi bi-bell fs-5"></i>
            @if(isset($menungguVerifikasi) && $menungguVerifikasi > 0)
                <span class="position-absolute top-0 start-100 translate-middle p-1 rounded-circle" style="background-color: #E58C9E;"></span>
            @endif
        </a>

        <div class="d-flex align-items-center gap-2">
            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; background-color: #F5C6D0; color: #1E1C1A; font-size: 0.78rem;">
                AD
            </div>
            <span class="fw-semibold text-dark" style="font-size: 0.85rem;">Admin</span>
        </div>
    </div>
</header>