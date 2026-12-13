<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Saya — Noona Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #FBF9F6;
            color: #181818;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .brand-logo {
            font-family: 'Instrument Serif', serif;
            font-size: 1.85rem;
            font-weight: 700;
            color: #181818;
            text-decoration: none;
        }
        .page-title {
            font-family: 'Instrument Serif', serif;
            font-size: clamp(2.4rem, 5vw, 3.6rem);
            line-height: 1.05;
            letter-spacing: -0.02em;
            color: #181818;
        }
        .kicker {
            font-size: 0.72rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #8A817C;
            font-weight: 600;
        }
        .btn-pill-pink {
            background-color: #F7D6DF;
            border: 1px solid #181818;
            color: #181818;
            border-radius: 999px;
            padding: 0.5rem 1.25rem;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .btn-pill-pink:hover {
            background-color: #f0c0ce;
            color: #181818;
        }
        .btn-pill-outline {
            background-color: #FFFFFF;
            border: 1px solid #181818;
            color: #181818;
            border-radius: 999px;
            padding: 0.45rem 1.15rem;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .btn-pill-outline:hover {
            background-color: #181818;
            color: #FFFFFF;
        }
        .card-table {
            background-color: #FFFFFF;
            border: 1px solid #EAE4DD;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(24, 24, 24, 0.03);
            padding: 1.5rem 2rem;
        }
        .table > :not(caption) > * > * {
            padding: 1.15rem 0.75rem;
            vertical-align: middle;
            border-bottom-color: #EAE4DD;
        }
        .table thead th {
            font-size: 0.8rem;
            font-weight: 600;
            color: #5C5550;
            border-bottom: 1px solid #DCD4CB;
        }
        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0.32rem 0.75rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
        }
        .status-pending {
            background-color: #E2F1E5;
            color: #266A38;
        }
        .status-confirmed {
            background-color: #E3EEFA;
            color: #1D5599;
        }
        .status-done {
            background-color: #EFECE8;
            color: #3F3A36;
        }
        .status-cancel {
            background-color: #FCE6E8;
            color: #A62632;
        }
        .badge-addon {
            display: inline-block;
            background-color: #F4F8F1;
            border: 1px solid #C8DEC0;
            color: #2E5A27;
            border-radius: 999px;
            padding: 0.2rem 0.65rem;
            font-size: 0.74rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="py-3 border-bottom" style="border-color: #EAE4DD !important; background-color: #FBF9F6;">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ url('/') }}" class="brand-logo">noona.</a>
            <div class="d-flex align-items-center gap-4">
                <a href="{{ url('/') }}" class="text-decoration-none text-dark small fw-medium">Beranda</a>
                <a href="{{ route('reservasi.riwayat') }}" class="text-decoration-none text-dark small fw-bold">Reservasi Saya</a>
                <a href="{{ route('reservasi.create') }}" class="btn-pill-pink">Buat reservasi ↗</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-5">
        <div class="mb-4">
            <div class="kicker mb-2">RESERVASI SAYA / RIWAYAT</div>
            <h1 class="page-title mb-0">setiap janji. tersimpan rapi.</h1>
        </div>

        @if(session('success'))
            <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="card-table">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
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
                            @php
                                $addonText = null;
                                $catatanTambahan = $r->catatan;

                                if ($r->catatan && str_starts_with($r->catatan, 'Add-on: ')) {
                                    $bagian = explode(' | ', $r->catatan, 2);
                                    $addonText = str_replace('Add-on: ', '', $bagian[0]);
                                    $catatanTambahan = $bagian[1] ?? null;
                                }

                                $statusClass = match($r->status_reservasi) {
                                    'Dikonfirmasi' => 'status-confirmed',
                                    'Selesai'      => 'status-done',
                                    'Dibatalkan'   => 'status-cancel',
                                    default        => 'status-pending',
                                };
                            @endphp
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $r->kode_reservasi }}</div>
                                    <div class="text-muted small">
                                        {{ $r->tanggal_reservasi }} · {{ substr($r->jam_reservasi, 0, 5) }} WIB
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $r->layanan->nama_layanan ?? '-' }}</div>
                                    <div class="text-muted small">
                                        {{ $r->stylist->nama_stylist ?? '-' }} · {{ $r->layanan->durasi ?? 60 }} menit
                                    </div>

                                    @if($addonText)
                                        <div class="mt-1">
                                            <span class="badge-addon">+ Add-on: {{ $addonText }}</span>
                                        </div>
                                    @else
                                        <div class="text-muted mt-1" style="font-size: 0.75rem;">
                                            Tanpa add-on
                                        </div>
                                    @endif

                                    @if($catatanTambahan)
                                        <div class="text-muted fst-italic mt-1" style="font-size: 0.74rem;">
                                            "{{ $catatanTambahan }}"
                                        </div>
                                    @endif
                                </td>
                                <td class="fw-bold">
                                    Rp{{ number_format($r->total_harga, 0, ',', '.') }}
                                </td>
                                <td>
                                    <span class="badge-status {{ $statusClass }}">
                                        <span>▪</span> {{ $r->status_reservasi }}
                                    </span>
                                    <div class="text-muted mt-1" style="font-size: 0.76rem;">
                                        Bayar: {{ $r->pembayaran->status_pembayaran ?? 'Menunggu Verifikasi' }}
                                    </div>
                                </td>
                                <td>
                                    @if($r->status_reservasi !== 'Dibatalkan' && ($r->pembayaran->status_pembayaran ?? '') !== 'Lunas')
                                        <a href="{{ url('/pembayaran/upload/' . $r->id_reservasi) }}" class="btn-pill-outline">
                                            Upload Bukti
                                        </a>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    Belum ada riwayat reservasi. <a href="{{ route('reservasi.create') }}" class="text-dark fw-bold">Buat reservasi pertama ↗</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $riwayat->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</body>
</html>