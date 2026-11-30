@extends('layouts.admin.app')

@section('content')
<nav aria-label="breadcrumb" class="mb-2">
    <ol class="breadcrumb mb-0" style="font-size: 0.8rem;">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-decoration-none"><i class="bi bi-house-door-fill"></i></a></li>
        <li class="breadcrumb-item active text-dark fw-medium">Layanan</li>
    </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="font-serif-noona display-6 mb-0">katalog layanan salon.</h1>
        <p class="text-muted mb-0" style="font-size: 0.82rem;">Kelola daftar perawatan utama, durasi, dan tarif Noona Salon by Cortis.</p>
    </div>
    <a href="{{ route('admin.layanan.create') }}" class="btn btn-noona-pink">+ Tambah Layanan</a>
</div>

<div class="noona-card p-4">
    <div class="table-responsive">
        <table class="table noona-table mb-0">
            <thead>
                <tr>
                    <th>NAMA LAYANAN</th>
                    <th>DESKRIPSI</th>
                    <th>DURASI</th>
                    <th>HARGA</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($layanans ?? $dataLayanan ?? [] as $item)
                <tr>
                    <td class="fw-semibold">{{ $item->nama_layanan }}</td>
                    <td class="text-muted">{{ Str::limit($item->deskripsi ?? '-', 60) }}</td>
                    <td>{{ $item->durasi }} menit</td>
                    <td class="fw-semibold">Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.layanan.edit', $item->id_layanan) }}" class="btn-noona-outline">Edit</a>
                            <form action="{{ route('admin.layanan.destroy', $item->id_layanan) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada data layanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection