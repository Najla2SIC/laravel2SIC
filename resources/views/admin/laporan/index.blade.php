@extends('layouts.admin.app')

@section('content')
<nav aria-label="breadcrumb" class="mb-2">
    <ol class="breadcrumb mb-0" style="font-size: 0.8rem;">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-decoration-none"><i class="bi bi-house-door-fill"></i></a></li>
        <li class="breadcrumb-item active text-dark fw-medium">Laporan</li>
    </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="font-serif-noona display-6 mb-0">laporan transaksi & omzet.</h1>
        <p class="text-muted mb-0" style="font-size: 0.82rem;">Rekapitulasi transaksi reservasi Noona Salon by Cortis.</p>
    </div>
    <button onclick="window.print()" class="btn btn-noona-pink"><i class="bi bi-printer me-1"></i> Cetak Laporan</button>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="metric-card" style="background-color: #DDF0F9;">
            <div class="text-muted small fw-semibold">Total Transaksi</div>
            <div class="fs-3 fw-bold mt-1">{{ $totalTransaksi }} Reservasi</div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="metric-card" style="background-color: #F7D9E0;">
            <div class="text-muted small fw-semibold">Total Omzet Terverifikasi</div>
            <div class="fs-3 fw-bold mt-1">Rp{{ number_format($totalOmzet, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="noona-card p-4">
    <div class="table-responsive">
        <table class="table noona-table mb-0">
            <thead>
                <tr>
                    <th>KODE</th>
                    <th>TANGGAL</th>
                    <th>PELANGGAN</th>
                    <th>LAYANAN</th>
                    <th>TOTAL</th>
                    <th>STATUS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $tr)
                <tr>
                    <td class="fw-semibold">{{ $tr->kode_reservasi }}</td>
                    <td>{{ $tr->tanggal_reservasi }}</td>
                    <td>{{ $tr->nama_pelanggan ?? '-' }}</td>
                    <td>{{ $tr->nama_layanan ?? '-' }}</td>
                    <td class="fw-semibold">Rp{{ number_format($tr->total_harga, 0, ',', '.') }}</td>
                    <td>{{ $tr->status_reservasi }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $transaksi->links('pagination::bootstrap-5') }}</div>
</div>
@endsection