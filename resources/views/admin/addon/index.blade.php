@extends('layouts.admin.app')

@section('content')
<nav aria-label="breadcrumb" class="mb-2">
    <ol class="breadcrumb mb-0" style="font-size: 0.8rem;">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-decoration-none"><i class="bi bi-house-door-fill"></i></a></li>
        <li class="breadcrumb-item active text-dark fw-medium">Add-on</li>
    </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="font-serif-noona display-6 mb-0">kelola perawatan tambahan.</h1>
        <p class="text-muted mb-0" style="font-size: 0.82rem;">Daftar opsi add-on yang dapat dipilih pelanggan saat reservasi.</p>
    </div>
    <button class="btn btn-noona-pink" data-bs-toggle="modal" data-bs-target="#modalTambahAddon">+ Tambah Add-on</button>
</div>

<div class="noona-card p-4">
    <form method="GET" action="{{ route('admin.addon.index') }}" class="row g-2 mb-3">
        <div class="col-md-4">
            <div class="input-group input-group-sm">
                <input type="text" name="search" class="form-control" style="border-color: #E8E2D9;" placeholder="Cari nama add-on..." value="{{ request('search') }}">
                <button type="submit" class="input-group-text bg-white" style="border-color: #E8E2D9;"><i class="bi bi-search"></i></button>
                @if(request('search'))
                    <a href="{{ route('admin.addon.index') }}" class="btn btn-outline-secondary ms-2">Clear</a>
                @endif
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table noona-table mb-0">
            <thead>
                <tr>
                    <th>NAMA ADD-ON</th>
                    <th>DESKRIPSI</th>
                    <th>DURASI</th>
                    <th>HARGA</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($addons as $item)
                <tr>
                    <td class="fw-semibold">{{ $item->nama_addon }}</td>
                    <td class="text-muted">{{ $item->deskripsi ?? '-' }}</td>
                    <td>+{{ $item->durasi_tambahan }} menit</td>
                    <td class="fw-semibold">Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('admin.addon.destroy', $item->id_addon) }}" method="POST" onsubmit="return confirm('Hapus add-on ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger rounded-pill px-3">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data add-on.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $addons->links('pagination::bootstrap-5') }}</div>
</div>

<div class="modal fade" id="modalTambahAddon" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.addon.store') }}" method="POST" class="modal-content rounded-4 border-0">
            @csrf
            <div class="modal-header border-0"><h5 class="fw-bold mb-0">Tambah Add-on Baru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label small fw-semibold">Nama Add-on</label><input type="text" name="nama_addon" class="form-control" required></div>
                <div class="mb-3"><label class="form-label small fw-semibold">Deskripsi Singkat</label><input type="text" name="deskripsi" class="form-control"></div>
                <div class="row g-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Harga (Rp)</label><input type="number" name="harga" class="form-control" required></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Durasi (+Menit)</label><input type="number" name="durasi_tambahan" class="form-control" value="15" required></div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-noona-pink">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection