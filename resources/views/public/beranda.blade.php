<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noona Salon by Cortis — Cantik Itu, Tinggal Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --noona-bg: #FAF8F5;
            --noona-cream: #F3EEE8;
            --noona-border: #E8E2D9;
            --noona-text: #1E1C1A;
            --noona-muted: #7A736B;
            --noona-pink: #F5C6D0;
            --noona-blue: #E2F1F8;
            --noona-green: #E3F1DF;
        }
        body {
            background-color: var(--noona-bg);
            color: var(--noona-text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.9rem;
        }
        .font-serif-noona {
            font-family: 'Instrument Serif', Georgia, serif;
            letter-spacing: -0.015em;
        }
        .noona-navbar {
            background-color: rgba(250, 248, 245, 0.92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--noona-border);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .nav-link-noona {
            color: #4A453E;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.88rem;
            transition: color 0.15s ease;
        }
        .nav-link-noona:hover {
            color: var(--noona-text);
        }
        .btn-noona-pink {
            background-color: var(--noona-pink);
            color: var(--noona-text);
            border: 1px solid #E5B2BD;
            font-weight: 600;
            border-radius: 999px;
            padding: 0.5rem 1.3rem;
            font-size: 0.85rem;
            text-decoration: none;
            display: inline-block;
        }
        .btn-noona-pink:hover {
            background-color: #EEB4C1;
            color: var(--noona-text);
        }
        .btn-noona-outline {
            background-color: #FFFFFF;
            color: var(--noona-text);
            border: 1px solid #D8D1C7;
            border-radius: 999px;
            padding: 0.45rem 1.15rem;
            font-size: 0.84rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
        }
        .btn-noona-outline:hover {
            background-color: var(--noona-cream);
            color: var(--noona-text);
        }
        .hero-section {
            background: linear-gradient(125deg, #E2F1F8 0%, #FAF8F5 55%, #F8E6EB 100%);
            padding: 4.5rem 0;
            border-bottom: 1px solid var(--noona-border);
        }
        .marquee-strip {
            background-color: #F7D9E0;
            border-bottom: 1px solid #EBC2CC;
            padding: 0.55rem 0;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            overflow: hidden;
            white-space: nowrap;
        }
        .noona-card {
            background-color: #FFFFFF;
            border: 1px solid var(--noona-border);
            border-radius: 18px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .noona-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(30, 28, 26, 0.05);
        }
        .step-badge {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

{{-- Navigasi Atas --}}
<nav class="noona-navbar">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
        {{-- Logo --}}
        <a href="{{ route('beranda') }}" class="text-decoration-none text-dark">
            <div class="font-serif-noona fs-2 lh-1">noona.</div>
            <div style="font-size: 0.6rem; letter-spacing: 0.14em; color: #7A736B;">SALON BY CORTIS</div>
        </a>

        {{-- Menu Tengah --}}
        <div class="d-flex flex-wrap align-items-center gap-4">
            <a href="#layanan" class="nav-link-noona">Layanan</a>
            <a href="#stylist" class="nav-link-noona">Stylist</a>
            <a href="#ulasan" class="nav-link-noona">Ulasan</a>
            @auth
                <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('pelanggan.dashboard') }}" class="nav-link-noona fw-semibold">
                    Dashboard
                </a>
                @if(Auth::user()->role !== 'admin')
                    <a href="{{ route('reservasi.riwayat') }}" class="nav-link-noona">Reservasi Saya</a>
                @endif
            @endauth
        </div>

        {{-- Kanan Atas: Status Login & Tombol Keluar / Masuk --}}
        <div class="d-flex flex-wrap align-items-center gap-2">
            @auth
                <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('pelanggan.dashboard') }}"
                   class="text-decoration-none text-dark fw-semibold px-3 py-2 rounded-pill"
                   style="background-color: #FFFFFF; border: 1px solid #E8E2D9; font-size: 0.82rem;">
                    <i class="bi bi-person-circle me-1"></i> Halo, {{ Auth::user()->name }}
                </a>

                <a href="{{ route('reservasi.create') }}" class="btn-noona-pink">
                    Reservasi Sekarang ↗
                </a>

                <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                    @csrf
                    <button type="submit" class="btn rounded-pill px-3 py-2"
                            style="background-color: #FFFFFF; border: 1px solid #D8D1C7; color: #7A2336; font-weight: 600; font-size: 0.82rem;">
                        Keluar
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="nav-link-noona me-2">Masuk</a>
                <a href="{{ route('reservasi.create') }}" class="btn-noona-pink">
                    Reservasi Sekarang ↗
                </a>
            @endauth
        </div>
    </div>
</nav>

{{-- Banner Utama --}}
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge rounded-pill px-3 py-2 mb-3" style="background-color: #FFFFFF; color: #1E1C1A; border: 1px solid #E8E2D9; font-size: 0.7rem; letter-spacing: 0.08em;">
                    HAIR · NAIL · MAKE UP
                </span>
                <h1 class="font-serif-noona display-2 lh-1 mb-3">
                    cantik itu.<br>tinggal booking.
                </h1>
                <p class="text-muted mb-4" style="font-size: 0.95rem; max-width: 460px;">
                    Rambut yang jatuh pas, kuku yang cantik, dan perasaan yang lebih baik. Temukan ritual perawatanmu di Noona — langsung dari rumah, kapan saja.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('reservasi.create') }}" class="btn-noona-pink">
                        Reservasi sekarang ↗
                    </a>
                    <a href="#layanan" class="btn-noona-outline">
                        Jelajahi layanan
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="p-3 bg-white rounded-5 border" style="border-color: #E8E2D9 !important;">
                    <img src="https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=900&q=80"
                         alt="Interior Noona Salon by Cortis"
                         class="img-fluid rounded-4 w-100" style="height: 360px; object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Strip Running Text --}}
<div class="marquee-strip text-center">
    WELCOME TO NOONA SALON BY CORTIS &nbsp; · &nbsp; RUANG KECIL, RASA PERCAYA DIRI BESAR &nbsp; · &nbsp; WELCOME TO NOONA SALON BY CORTIS
</div>

{{-- Katalog Layanan --}}
<section id="layanan" class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
            <div>
                <div class="text-uppercase fw-semibold text-muted" style="font-size: 0.7rem; letter-spacing: 0.1em;">PILIH PERAWATAN</div>
                <h2 class="font-serif-noona display-5 mb-0">pilih yang bikin kamu bersinar.</h2>
            </div>
            <a href="{{ route('reservasi.create') }}" class="btn-noona-outline">Semua layanan →</a>
        </div>

        <div class="row g-4">
            @forelse($layanans ?? \Illuminate\Support\Facades\DB::table('layanan')->take(4)->get() as $layanan)
                <div class="col-sm-6 col-lg-3">
                    <div class="noona-card p-3 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between text-muted mb-2" style="font-size: 0.75rem;">
                                <span class="text-uppercase fw-semibold">PERAWATAN</span>
                                <span>{{ $layanan->durasi }} menit</span>
                            </div>
                            <h5 class="fw-bold mb-1">{{ $layanan->nama_layanan }}</h5>
                            <p class="text-muted mb-3" style="font-size: 0.8rem;">{{ Str::limit($layanan->deskripsi ?? 'Perawatan personal oleh tim ahli Noona Salon.', 65) }}</p>
                        </div>
                        <div>
                            <div class="fs-5 fw-bold mb-3">Rp{{ number_format($layanan->harga, 0, ',', '.') }}</div>
                            <a href="{{ route('reservasi.create') }}" class="btn-noona-pink w-100 text-center">Pilih Layanan</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-4">Katalog layanan sedang diperbarui.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- Tim Stylist --}}
<section id="stylist" class="py-5 border-top" style="border-color: #E8E2D9 !important;">
    <div class="container">
        <div class="mb-4">
            <div class="text-uppercase fw-semibold text-muted" style="font-size: 0.7rem; letter-spacing: 0.1em;">TIM PENATA KAMI</div>
            <h2 class="font-serif-noona display-5 mb-0">kenalan dengan tangan ajaib kami.</h2>
        </div>

        <div class="row g-4">
            @forelse($stylists ?? \Illuminate\Support\Facades\DB::table('stylist')->take(4)->get() as $st)
                <div class="col-sm-6 col-lg-3">
                    <div class="noona-card p-4 h-100">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold mb-3"
                             style="width: 52px; height: 52px; background-color: #F5C6D0; font-size: 1.1rem;">
                            {{ strtoupper(substr($st->nama_stylist, 0, 2)) }}
                        </div>
                        <h5 class="fw-bold mb-1">{{ $st->nama_stylist }}</h5>
                        <div class="text-muted mb-2" style="font-size: 0.82rem;">{{ $st->spesialisasi ?? 'Hair & Beauty Stylist' }}</div>
                        <span class="badge rounded-pill px-3 py-1" style="background-color: #E3F1DF; color: #2D5A27; font-size: 0.72rem;">
                            Tersedia hari ini
                        </span>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-3">Daftar stylist siap melayani reservasi kamu.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- Cara Reservasi 4 Langkah --}}
<section class="py-5" style="background-color: #F3EEE8; border-top: 1px solid #E8E2D9; border-bottom: 1px solid #E8E2D9;">
    <div class="container">
        <div class="mb-4">
            <div class="text-uppercase fw-semibold text-muted" style="font-size: 0.7rem; letter-spacing: 0.1em;">LANGKAH MUDAH</div>
            <h2 class="font-serif-noona display-5 mb-0">cara reservasi di Noona.</h2>
        </div>

        <div class="row g-3">
            <div class="col-md-3">
                <div class="noona-card p-4 h-100">
                    <span class="step-badge mb-3" style="background-color: #F5C6D0;">1</span>
                    <h6 class="fw-bold">Pilih Layanan</h6>
                    <p class="text-muted mb-0" style="font-size: 0.8rem;">Jelajahi katalog dan pilih perawatan yang kamu inginkan.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="noona-card p-4 h-100">
                    <span class="step-badge mb-3" style="background-color: #DDF0F9;">2</span>
                    <h6 class="fw-bold">Pilih Stylist & Waktu</h6>
                    <p class="text-muted mb-0" style="font-size: 0.8rem;">Tentukan penata favoritmu dan slot jadwal yang tersedia.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="noona-card p-4 h-100">
                    <span class="step-badge mb-3" style="background-color: #E3F1DF;">3</span>
                    <h6 class="fw-bold">Isi Data & Bayar</h6>
                    <p class="text-muted mb-0" style="font-size: 0.8rem;">Konfirmasi pesanan dan unggah bukti transfer untuk verifikasi.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="noona-card p-4 h-100">
                    <span class="step-badge mb-3" style="background-color: #F7F2DF;">4</span>
                    <h6 class="fw-bold">Datang & Cantik!</h6>
                    <p class="text-muted mb-0" style="font-size: 0.8rem;">Kami siap menyambut dan merawatmu sesuai jadwal pilihan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Ulasan Pelanggan --}}
<section id="ulasan" class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
            <div>
                <div class="text-uppercase fw-semibold text-muted" style="font-size: 0.7rem; letter-spacing: 0.1em;">KATA TEMAN NOONA</div>
                <h2 class="font-serif-noona display-5 mb-0">pulang bawa senyum baru.</h2>
            </div>
            <span class="fw-semibold" style="font-size: 0.85rem;">★ 4.9 dari 240+ ulasan</span>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="noona-card p-4 h-100">
                    <div class="mb-2">★★★★★</div>
                    <p class="text-muted mb-3" style="font-size: 0.84rem;">"Akhirnya ketemu make up style yang aku banget. Pas sehari dengan maunya aku!"</p>
                    <div class="fw-bold" style="font-size: 0.82rem;">Blair Waldorf</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="noona-card p-4 h-100">
                    <div class="mb-2">★★★★★</div>
                    <p class="text-muted mb-3" style="font-size: 0.84rem;">"Salonnya nyaman, hasil warnanya cantik. Rasanya seperti main ke rumah teman."</p>
                    <div class="fw-bold" style="font-size: 0.82rem;">Regina George</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="noona-card p-4 h-100">
                    <div class="mb-2">★★★★★</div>
                    <p class="text-muted mb-3" style="font-size: 0.84rem;">"Kuku rapi, hati senang. Reservasinya gampang dan nggak perlu antre sama sekali!"</p>
                    <div class="fw-bold" style="font-size: 0.82rem;">Cher Horowitz</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Footer --}}
<footer class="py-5 border-top" style="background-color: #F3EEE8; border-color: #E8E2D9 !important; font-size: 0.82rem;">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-4">
        <div>
            <div class="font-serif-noona fs-3 lh-1">noona.</div>
            <div class="text-muted mb-2" style="font-size: 0.65rem; letter-spacing: 0.14em;">SALON BY CORTIS</div>
            <div class="text-muted">Ruang kecil, rasa percaya diri besar.</div>
        </div>
        <div>
            <div class="fw-bold mb-1">Informasi Salon</div>
            <div class="text-muted">Jl. Melati No. 18, Bandung</div>
            <div class="text-muted">0812 3456 7890</div>
        </div>
        <div>
            <div class="fw-bold mb-1">Jam Buka</div>
            <div class="text-muted">Senin–Sabtu · 09.00–18.00 WIB</div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>