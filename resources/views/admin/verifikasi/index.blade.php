@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    <h2 class="h4">Verifikasi Pembayaran Pelanggan</h2>
    <p class="text-muted">Periksa bukti transfer dan konfirmasi jadwal reservasi pelanggan.</p>
</div>

<div class="card card-body border-0 shadow table-wrapper table-responsive">
    <table class="table table-hover align-items-center">
        <thead>
            <tr>
                <th>Kode Booking</th>
                <th>Pelanggan</th>
                <th>Layanan</th>
                <th>Total Bayar</th>
                <th>Bukti Transfer</th>
                <th>Status</th>
                <th>Aksi Verifikasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pembayaran as $bayar)
            <tr>
                <td class="fw-bold">{{ $bayar->reservasi->kode_reservasi ?? '-' }}</td>
                <td>{{ $bayar->reservasi->user->name ?? '-' }}</td>
                <td>{{ $bayar->reservasi->layanan->nama_layanan ?? '-' }}</td>
                <td>Rp{{ number_format($bayar->total_bayar, 0, ',', '.') }}</td>
                <td>
                    @if($bayar->bukti_pembayaran)
                        <a href="{{ asset('uploads/bukti/' . $bayar->bukti_pembayaran) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat Bukti</a>
                    @else
                        <span class="text-muted small">Belum upload</span>
                    @endif
                </td>
                <td>
                    @if($bayar->status_pembayaran == 'Lunas')
                        <span class="badge bg-success">Lunas</span>
                    @elseif($bayar->status_pembayaran == 'Ditolak')
                        <span class="badge bg-danger">Ditolak</span>
                    @else
                        <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                    @endif
                </td>
                <td>
                    <form action="{{ route('admin.verifikasi.update', $bayar->id_pembayaran) }}" method="POST" class="d-flex gap-1">
                        @csrf
                        @method('PUT')
                        <button type="submit" name="status_pembayaran" value="Lunas" class="btn btn-success btn-sm">Terima</button>
                        <button type="submit" name="status_pembayaran" value="Ditolak" class="btn btn-danger btn-sm">Tolak</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted py-4">Belum ada data pembayaran masuk.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">
        {{ $pembayaran->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
