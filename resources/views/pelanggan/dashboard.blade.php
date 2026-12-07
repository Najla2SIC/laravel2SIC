<div>
    <!-- I have not failed. I've just found 10,000 ways that won't work. - Thomas Edison -->
</div>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan — Noona Salon by Cortis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #FAF8F5;
            color: #1E1C1A;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.9rem;
        }
        .font-serif-noona {
            font-family: 'Instrument Serif', Georgia, serif;
            letter-spacing: -0.01em;
        }
        .noona-navbar {
            background-color: #FAF8F5;
            border-bottom: 1px solid #E8E2D9;
            padding: 1rem 0;
        }
        .nav-link-noona {
            color: #4A453E;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.88rem;
            padding-bottom: 4px;
        }
        .nav-link-noona.active {
            color: #1E1C1A;
            font-weight: 600;
            border-bottom: 2px solid #1E1C1A;
        }
        .btn-noona-pink {
            background-color: #F5C6D0;
            color: #1E1C1A;
            border: 1px solid #E5B2BD;
            font-weight: 600;
            border-radius: 999px;
            padding: 0.45rem 1.25rem;
            font-size: 0.85rem;
            text-decoration: none;
        }
        .btn-noona-pink:hover {
            background-color: #EEB4C1;
            color: #1E1C1A;
        }
        .btn-noona-outline {
            background-color: #FFFFFF;
            color: #1E1C1A;
            border: 1px solid #D8D1C7;
            border-radius: 999px;
            padding: 0.4rem 1.05rem;
            font-size: 0.82rem;
            font-weight: 500;
            text-decoration: none;
        }
        .btn-noona-outline:hover {
            background-color: #F3EEE8;
            color: #1E1C1A;
        }
        .hero-welcome {
            background: linear-gradient(110deg, #E2F1F8 0%, #F5EFEA 55%, #F8E5EA 100%);
            border-bottom: 1px solid #E8E2D9;
            padding: 2.75rem 0;
        }
        .notif-sage {
            background-color: #E4EEDB;
            border: 1px solid #CFE0C1;
            border-radius: 14px;
            padding: 0.9rem 1.2rem;
        }
        .noona-card {
            background-color: #FFFFFF;
            border: 1px solid #E8E2D9;
            border-radius: 18px;
        }
        .date-box {
            background-color: #DCEEF7;
            border-radius: 14px;
            padding: 1.1rem 1.25rem;
            text-align: center;
            min-width: 135px;
        }
    </style>
</head>
<body>

{{-- Navigasi Atas --}}
<nav class="noona-navbar">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
        <a href="{{ route('beranda') }}" class="text-decoration-none text-dark">
            <div class="font-serif-noona fs-2 lh-1">noona.</div>
            <div style="font-size: 0.6rem; letter-spacing: 0.14em; color: #7A736B;">SALON BY CORTIS</div>
        </a>

        <div class="d-flex align-items-center gap-4">
            <a href="{{ route('beranda') }}" class="nav-link-noona">Beranda</a>
            <a href="{{ route('reservasi.create') }}" class="nav-link-noona">Layanan</a>
            <a href="{{ route('pelanggan.dashboard') }}" class="nav-link-noona active">Dashboard</a>
            <a href="{{ route('reservasi.riwayat') }}" class="nav-link-noona">Reservasi Saya</a>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('reservasi.create') }}" class="btn-noona-pink">
                Reservasi Baru <i class="bi bi-arrow-up-right ms-1"></i>
            </a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn-noona-outline">Keluar</button>
            </form>
        </div>
    </div>
</nav>

{{-- Banner Selamat Datang --}}
<section class="hero-welcome">
    <div class="container">
        <div class="text-uppercase fw-semibold mb-1" style="font-size: 0.7rem; letter-spacing: 0.1em; color: #7A736B;">
            DASHBOARD PELANGGAN
        </div>
        <h1 class="font-serif-noona display-4 mb-2">
            Welcome home, {{ Auth::user()->name }}!
        </h1>
        <p class="text-muted mb-4" style="font-size: 0.9rem;">
            Lihat reservasi mendatang, pantau notifikasi terbaru, dan buat janji baru dengan satu langkah.
        </p>

        <div class="fw-semibold mb-2" style="font-size: 0.85rem;">Notifikasi terbaru</div>
        <div class="d-flex flex-column gap-2" style="max-width: 580px;">
            @if($reservasiMendatang)
                <div class="notif-sage alert alert-dismissible fade show mb-0 d-flex align-items-start gap-3" role="alert">
                    <i class="bi bi-check-circle-fill text-success mt-1"></i>
                    <div class="lh-sm">
                        <div class="fw-semibold" style="font-size: 0.84rem;">
                            {{ $reservasiMendatang->status_reservasi == 'Dikonfirmasi' ? 'Reservasi besok dikonfirmasi' : 'Reservasi berhasil dibuat' }}
                        </div>
                        <div class="text-muted mt-1" style="font-size: 0.78rem;">
                            Tim Noona siap menyambutmu pada {{ \Carbon\Carbon::parse($reservasiMendatang->tanggal_reservasi)->locale('id')->translatedFormat('l, d F') }} · {{ substr($reservasiMendatang->jam_reservasi, 0, 5) }} WIB.
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" style="font-size: 0.7rem;"></button>
                </div>
            @else
                <div class="notif-sage alert alert-dismissible fade show mb-0 d-flex align-items-start gap-3" role="alert">
                    <i class="bi bi-stars text-success mt-1"></i>
                    <div class="lh-sm">
                        <div class="fw-semibold" style="font-size: 0.84rem;">Selamat datang di Noona Salon by Cortis!</div>
                        <div class="text-muted mt-1" style="font-size: 0.78rem;">
                            Belum ada notifikasi baru. Mulai pilih perawatan cantikmu hari ini.
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" style="font-size: 0.7rem;"></button>
                </div>
            @endif
        </div>
    </div>
</section>

{{-- Bagian Utama --}}
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <h4 class="font-serif-noona fs-2 mb-0">Sampai jumpa, {{ Auth::user()->name }} ♡</h4>
            <span class="text-muted" style="font-size: 0.78rem;">
                Status diperbarui {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d M Y · H.i') }} WIB
            </span>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                @if($reservasiMendatang)
                    <div class="noona-card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted fw-semibold" style="font-size: 0.78rem;">{{ $reservasiMendatang->kode_reservasi }}</span>
                            <div class="d-flex gap-2">
                                <span class="badge rounded-pill px-3 py-1" style="background-color: #E3F1DF; color: #2D5A27;">
                                    • {{ $reservasiMendatang->status_reservasi }}
                                </span>
                                @if($reservasiMendatang->pembayaran)
                                    <span class="badge rounded-pill px-3 py-1" style="background-color: #DDF0F9; color: #1E4E68;">
                                        • {{ $reservasiMendatang->pembayaran->status_pembayaran }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-4 py-2">
                            <div class="date-box">
                                <div class="text-uppercase fw-bold text-muted" style="font-size: 0.7rem;">
                                    {{ \Carbon\Carbon::parse($reservasiMendatang->tanggal_reservasi)->locale('id')->translatedFormat('l') }}
                                </div>
                                <div class="display-5 fw-bold lh-1 my-1">
                                    {{ \Carbon\Carbon::parse($reservasiMendatang->tanggal_reservasi)->format('d') }}
                                </div>
                                <div class="text-muted" style="font-size: 0.78rem;">
                                    {{ \Carbon\Carbon::parse($reservasiMendatang->tanggal_reservasi)->locale('id')->translatedFormat('F Y') }}
                                </div>
                                <div class="fw-semibold mt-1" style="font-size: 0.78rem;">
                                    {{ substr($reservasiMendatang->jam_reservasi, 0, 5) }} WIB
                                </div>
                            </div>

                            <div class="flex-grow-1">
                                <h4 class="fw-bold mb-1">{{ $reservasiMendatang->layanan->nama_layanan ?? 'Perawatan Salon' }}</h4>
                                <div class="text-muted mb-2" style="font-size: 0.85rem;">
                                    Bersama {{ $reservasiMendatang->stylist->nama_stylist ?? 'Stylist Noona' }} · Noona Salon by Cortis
                                </div>
                                <div class="text-muted" style="font-size: 0.8rem;">Jl. Melati No. 18, Bandung</div>
                                @if($reservasiMendatang->catatan)
                                    <div class="text-muted fst-italic mt-1" style="font-size: 0.78rem;">Catatan: {{ $reservasiMendatang->catatan }}</div>
                                @endif
                            </div>
                        </div>

                        <hr style="border-color: #E8E2D9;">

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                            <div>
                                <div class="text-muted" style="font-size: 0.75rem;">Total pembayaran</div>
                                <div class="fs-4 fw-bold">Rp{{ number_format($reservasiMendatang->total_harga, 0, ',', '.') }}</div>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('reservasi.riwayat') }}" class="btn-noona-outline">Lihat riwayat</a>
                                <a href="{{ route('reservasi.create') }}" class="btn-noona-pink">Buat janji lagi</a>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="noona-card p-5 text-center">
                        <h5 class="fw-bold mb-1">Belum ada jadwal perawatan mendatang</h5>
                        <p class="text-muted mb-3" style="font-size: 0.85rem;">Yuk jadwalkan perawatan rambut, kuku, atau rias bersama stylist favoritmu.</p>
                        <a href="{{ route('reservasi.create') }}" class="btn-noona-pink">Reservasi Sekarang →</a>
                    </div>
                @endif
            </div>

            <div class="col-lg-4 d-flex flex-column gap-3">
                <div class="noona-card p-4">
                    <h6 class="fw-bold mb-2">Sebelum kamu datang</h6>
                    <p class="text-muted mb-2" style="font-size: 0.8rem;">
                        Datang 10 menit lebih awal. Tunjukkan kode reservasi kepada tim kami saat tiba.
                    </p>
                    <p class="text-muted mb-3" style="font-size: 0.8rem;">
                        Ingin ubah jadwal? Hubungi salon paling lambat 24 jam sebelum perawatan.
                    </p>
                    <a href="{{ route('beranda') }}" class="btn-noona-outline d-inline-block">
                        <i class="bi bi-geo-alt me-1"></i> Petunjuk lokasi
                    </a>
                </div>

                <div class="p-3 px-4 rounded-4" style="background-color: #F7D9E0; border: 1px solid #EBC2CC; font-size: 0.82rem;">
                    ♡ Kami sudah siapkan kursi dan waktu khusus untukmu.
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Footer --}}
<footer class="py-4 border-top" style="background-color: #F3EEE8; border-color: #E8E2D9 !important; font-size: 0.8rem;">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="font-serif-noona fs-4 lh-1">noona.</div>
            <div class="text-muted" style="font-size: 0.65rem; letter-spacing: 0.12em;">SALON BY CORTIS</div>
        </div>
        <div class="text-center">
            <div class="fw-semibold">Ruang kecil, rasa percaya diri besar.</div>
            <div class="text-muted">Jl. Melati No. 18, Bandung · 0812 3456 7890</div>
        </div>
        <div class="text-muted">Senin–Sabtu · 09.00–18.00 WIB</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>