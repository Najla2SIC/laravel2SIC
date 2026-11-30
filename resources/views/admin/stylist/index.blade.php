@extends('layouts.admin.app')

@section('content')
<nav aria-label="breadcrumb" class="mb-2">
    <ol class="breadcrumb mb-0" style="font-size: 0.8rem;">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-decoration-none"><i class="bi bi-house-door-fill"></i></a></li>
        <li class="breadcrumb-item active text-dark fw-medium">Stylist</li>
    </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="font-serif-noona display-6 mb-0">manajemen tim stylist.</h1>
        <p class="text-muted mb-0" style="font-size: 0.82rem;">Daftar penata rambut dan kecantikan Noona Salon by Cortis.</p>
    </div>
    <button class="btn btn-noona-pink" data-bs-toggle="modal" data-bs-target="#modalTambahStylist">+ Tambah Stylist</button>
</div>

<div class="noona-card p-4">
    <form method="GET" action="{{ route('admin.stylist.index') }}" class="row g-2 mb-3">
        <div class="col-md-4">
            <div class="input-group input-group-sm">
                <input type="text" name="search" class="form-control" style="border-color: #E8E2D9;" placeholder="Cari nama atau spesialisasi..." value="{{ request('search') }}">
                <button type="submit" class="input-group-text bg-white" style="border-color: #E8E2D9;"><i class="bi bi-search"></i></button>
                @if(request('search'))
                    <a href="{{ route('admin.stylist.index') }}" class="btn btn-outline-secondary ms-2">Clear</a>
                @endif
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table noona-table mb-0">
            <thead>
                <tr>
                    <th>NAMA STYLIST</th>
                    <th>SPESIALISASI</th>
                    <th>NO. HP</th>
                    <th>STATUS</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stylists as $st)
                <tr>
                    <td class="fw-semibold">{{ $st->nama_stylist }}</td>
                    <td>{{ $st->spesialisasi ?? '-' }}</td>
                    <td>{{ $st->no_hp ?? '-' }}</td>
                    <td><span class="badge rounded-pill px-2 py-1" style="background-color: #E3F1DF; color: #2D5A27;">{{ ucfirst($st->status_kerja ?? 'aktif') }}</span></td>
                    <td>
                        <form action="{{ route('admin.stylist.destroy', $st->id_stylist) }}" method="POST" onsubmit="return confirm('Hapus stylist ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger rounded-pill px-3">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data stylist.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $stylists->links('pagination::bootstrap-5') }}</div>
</div>

<div class="modal fade" id="modalTambahStylist" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.stylist.store') }}" method="POST" class="modal-content rounded-4 border-0">
            @csrf
            <div class="modal-header border-0"><h5 class="fw-bold mb-0">Tambah Stylist Baru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label small fw-semibold">Nama Stylist</label><input type="text" name="nama_stylist" class="form-control" required></div>
                <div class="mb-3"><label class="form-label small fw-semibold">Spesialisasi</label><input type="text" name="spesialisasi" class="form-control" placeholder="Contoh: Potong & Tata Rambut" required></div>
                <div class="mb-3"><label class="form-label small fw-semibold">Nomor HP</label><input type="text" name="no_hp" class="form-control"></div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-noona-pink">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection