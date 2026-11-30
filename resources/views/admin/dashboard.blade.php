@extends('layouts.admin.app')

@section('content')
{{-- Breadcrumb Gaya Modul 8 --}}
<nav aria-label="breadcrumb" class="mb-2">
    <ol class="breadcrumb mb-0" style="font-size: 0.8rem;">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-decoration-none"><i class="bi bi-house-door-fill"></i></a></li>
        <li class="breadcrumb-item active text-dark fw-medium" aria-current="page">Dashboard</li>
    </ol>
</nav>

{{-- Judul Halaman & Tombol Pink Pastel Noona --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="font-serif-noona display-6 mb-0">hari yang baik dimulai dari sini.</h1>
        <p class="text-muted mb-0" style="font-size: 0.82rem;">Ringkasan operasional dan data reservasi Noona Salon by Cortis</p>
    </div>
    <a href="{{ route('reservasi.create') }}" class="btn btn-noona-pink">
        + Tambah Reservasi
    </a>
</div>

{{-- 4 Kartu Metrik Pastel Noona --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="metric-card" style="background-color: #DDF0F9;">
            <div class="text-muted small fw-semibold">Total reservasi</div>
            <div class="fs-3 fw-bold text-dark mt-1">{{ $totalReservasi }}</div>
            <div class="text-muted" style="font-size: 0.75rem;">Seluruh riwayat booking</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="metric-card" style="background-color: #F7D9E0;">
            <div class="text-muted small fw-semibold">Total pendapatan</div>
            <div class="fs-4 fw-bold text-dark mt-1">Rp{{ number_format($pendapatan, 0, ',', '.') }}</div>
            <div class="text-muted" style="font-size: 0.75rem;">Pembayaran terverifikasi</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="metric-card" style="background-color: #F7F2DF;">
            <div class="text-muted small fw-semibold">Menunggu konfirmasi</div>
            <div class="fs-3 fw-bold text-dark mt-1">{{ $menungguVerifikasi }}</div>
            <div class="text-muted" style="font-size: 0.75rem;">Perlu ditindak lanjut</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="metric-card" style="background-color: #E3F1DF;">
            <div class="text-muted small fw-semibold">Pelanggan baru</div>
            <div class="fs-3 fw-bold text-dark mt-1">{{ $pelangganBaru }}</div>
            <div class="text-muted" style="font-size: 0.75rem;">Akun pelanggan terdaftar</div>
        </div>
    </div>
</div>

{{-- Kartu Tabel Gaya Modul 8 dengan Warna Noona --}}
<div class="noona-card p-4">
    {{-- Baris Filter & Search Sejajar di Atas Tabel --}}
    <form method="GET" action="{{ route('admin.dashboard') }}" class="row g-2 mb-3">
        <div class="col-md-2">
            <select name="status" onchange="this.form.submit()" class="form-select form-select-sm" style="border-color: #E8E2D9;">
                <option value="">All Status</option>
                <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Dikonfirmasi" {{ request('status') == 'Dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>
        <div class="col-md-4">
            <div class="input-group input-group-sm">
                <input type="text" name="search" class="form-control" style="border-color: #E8E2D9;" placeholder="Search" value="{{ request('search') }}">
                <button type="submit" class="input-group-text bg-white" style="border-color: #E8E2D9;"><i class="bi bi-search"></i></button>
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary ms-2">Clear</a>
                @endif
            </div>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table noona-table mb-0">
            <thead>
                <tr>
                    <th>KODE</th>
                    <th>PELANGGAN</th>
                    <th>JADWAL</th>
                    <th>LAYANAN / STYLIST</th>
                    <th>TOTAL</th>
                    <th>STATUS</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservasiTerbaru as $rev)
                <tr>
                    <td class="fw-semibold">{{ $rev->kode_reservasi }}</td>
                    <td>{{ $rev->user->name ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($rev->tanggal_reservasi)->format('Y-m-d') }} · {{ substr($rev->jam_reservasi, 0, 5) }}</td>
                    <td>
                        <div>{{ $rev->layanan->nama_layanan ?? '-' }}</div>
                        <small class="text-muted">{{ $rev->stylist->nama_stylist ?? '-' }}</small>
                    </td>
                    <td class="fw-semibold">Rp{{ number_format($rev->total_harga, 0, ',', '.') }}</td>
                    <td>
                        @php
                            $badgeStyle = match($rev->status_reservasi) {
                                'Dikonfirmasi' => 'background-color: #DDF0F9; color: #1E4E68;',
                                'Selesai' => 'background-color: #E3F1DF; color: #2D5A27;',
                                'Dibatalkan' => 'background-color: #F7D9E0; color: #7A2336;',
                                default => 'background-color: #F7F2DF; color: #6E5A1E;',
                            };
                        @endphp
                        <span class="badge rounded-pill px-2 py-1" style="{{ $badgeStyle }} font-weight: 600;">
                            {{ $rev->status_reservasi }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.verifikasi.index') }}" class="btn-noona-outline">
                            Verifikasi
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada data reservasi masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection