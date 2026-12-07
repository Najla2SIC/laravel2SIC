<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Saya — Noona Salon by Cortis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { background-color: #FAF7F2; color: #231F20; font-family: 'Plus Jakarta Sans', sans-serif; }
        .serif { font-family: 'Playfair Display', serif; }
        .card-salon { background: #FFFFFF; border: 1px solid #E6DFD5; border-radius: 22px; }
        .btn-pink { background-color: #F4C2C2; color: #231F20; border: 1px solid #231F20; border-radius: 50px; font-weight: 600; padding: 9px 22px; }
    </style>
</head>
<body>
    <nav class="navbar py-3 border-bottom bg-white">
        <div class="container">
            <a class="navbar-brand serif fs-3 fw-bold lh-1" href="{{ route('beranda') }}">noona.</a>
            <div class="d-flex align-items-center gap-4 small">
                <a href="{{ route('beranda') }}" class="text-decoration-none text-dark">Beranda</a>
                <a href="{{ route('reservasi.riwayat') }}" class="text-decoration-none text-dark fw-bold">Reservasi Saya</a>
                <a href="{{ route('reservasi.create') }}" class="btn btn-pink btn-sm">Buat reservasi ↗</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="text-uppercase text-muted mb-1" style="font-size: 0.7rem; letter-spacing: 2px;">RESERVASI SAYA / RIWAYAT</div>
        <h1 class="display-5 serif fw-bold mb-4">setiap janji. tersimpan rapi.</h1>

        <div class="card-salon p-4 shadow-sm">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="small text-muted" style="background-color: #F8F5F0;">
                        <tr>
                            <th>Kode / Jadwal</th>
                            <th>Layanan / Stylist</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayat as $r)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $r->kode_reservasi }}</div>
                                <div class="text-muted small">{{ $r->tanggal_reservasi }} · {{ substr($r->jam_reservasi, 0, 5) }} WIB</div>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $r->layanan->nama_layanan }}</div>
                                <div class="text-muted small">{{ $r->stylist->nama_stylist }} · {{ $r->layanan->durasi }} menit</div>
                            </td>
                            <td class="fw-bold">Rp{{ number_format($r->total_harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2" style="background-color: #E2F1E5; color: #2D6A3E;">● {{ $r->status_reservasi }}</span>
                                <div class="text-muted mt-1" style="font-size: 0.72rem;">Bayar: {{ $r->pembayaran->status_pembayaran ?? '-' }}</div>
                            </td>
                            <td>
                                @if(($r->pembayaran->status_pembayaran ?? '') != 'Lunas')
                                    <a href="{{ route('reservasi.pembayaran', $r->kode_reservasi) }}" class="btn btn-outline-dark rounded-pill btn-sm px-3">Upload Bukti</a>
                                @else
                                    <span class="text-muted small">Terverifikasi</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">Belum ada riwayat janji perawatan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $riwayat->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</body>
</html>
