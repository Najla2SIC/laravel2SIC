<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan — Noona Salon by Cortis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --noona-bg: #FAF8F5;
            --noona-sidebar: #F3EEE8;
            --noona-border: #E6DFD5;
            --noona-text: #1E1C1A;
            --noona-muted: #787067;
            --noona-pink: #F5C6D0;
            --noona-pink-dark: #D98A9C;
            --noona-banner: #EAD7DC;
        }
        body {
            background-color: var(--noona-bg);
            color: var(--noona-text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            overflow-x: hidden;
        }
        .font-serif-noona {
            font-family: 'Instrument Serif', Georgia, serif;
            letter-spacing: -0.015em;
        }
        /* Sidebar Kiri */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: var(--noona-sidebar);
            border-right: 1px solid var(--noona-border);
            position: fixed;
            top: 0;
            left: 0;
            padding: 1.5rem 1rem;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }
        .sidebar-label {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #9A9187;
            margin: 1.35rem 0 0.5rem 0.75rem;
            text-transform: uppercase;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 0.85rem;
            border-radius: 10px;
            color: #4A443D;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            margin-bottom: 0.2rem;
            transition: all 0.15s ease;
        }
        .sidebar-link:hover {
            background-color: rgba(255, 255, 255, 0.6);
            color: var(--noona-text);
        }
        .sidebar-link.active {
            background-color: #FFFFFF;
            color: var(--noona-text);
            font-weight: 600;
            box-shadow: 0 2px 6px rgba(30, 28, 26, 0.04);
        }
        /* Konten Utama */
        .main-wrapper {
            margin-left: 250px;
            min-height: 100vh;
        }
        .topbar {
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--noona-border);
            padding: 0.85rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .search-input {
            background-color: var(--noona-bg);
            border: 1px solid var(--noona-border);
            border-radius: 8px;
            padding: 0.45rem 0.9rem;
            font-size: 0.85rem;
            width: 260px;
        }
        .search-input:focus {
            outline: none;
            border-color: var(--noona-pink-dark);
        }
        .avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--noona-pink);
            color: var(--noona-text);
            font-weight: 700;
            font-size: 0.82rem;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .status-dot {
            width: 9px;
            height: 9px;
            background-color: #22C55E;
            border: 2px solid #FFFFFF;
            border-radius: 50%;
            position: absolute;
            bottom: 0;
            right: 0;
        }
        /* Banner Atas Ala Dash UI */
        .hero-banner {
            background: linear-gradient(120deg, #F3D5DC 0%, #E7DCE2 55%, #DCE8EE 100%);
            padding: 2.25rem 2rem 5.5rem;
            border-bottom: 1px solid var(--noona-border);
        }
        .btn-buat-janji {
            background-color: #FFFFFF;
            color: var(--noona-text);
            border: 1px solid var(--noona-border);
            border-radius: 8px;
            padding: 0.6rem 1.2rem;
            font-size: 0.86rem;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            transition: transform 0.15s ease;
        }
        .btn-buat-janji:hover {
            background-color: #FAF8F5;
            color: var(--noona-text);
            transform: translateY(-1px);
        }
        /* Kartu Metrik Overlapping */
        .stats-container {
            margin-top: -3.75rem;
            padding: 0 2rem;
        }
        .stat-card {
            background-color: #FFFFFF;
            border: 1px solid var(--noona-border);
            border-radius: 12px;
            padding: 1.35rem;
            box-shadow: 0 4px 14px rgba(30, 28, 26, 0.03);
            height: 100%;
        }
        .stat-icon {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }
        /* Tabel Daftar Reservasi */
        .table-card {
            background-color: #FFFFFF;
            border: 1px solid var(--noona-border);
            border-radius: 12px;
            margin: 1.75rem 2rem 2.5rem;
            box-shadow: 0 4px 14px rgba(30, 28, 26, 0.03);
            overflow: hidden;
        }
        .table thead th {
            background-color: #F6F2EC;
            color: #6E665E;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 0.85rem 1.25rem;
            border-bottom: 1px solid var(--noona-border);
        }
        .table tbody td {
            padding: 1rem 1.25rem;
            font-size: 0.88rem;
            vertical-align: middle;
            border-bottom: 1px solid #F1ECE4;
        }
        @media (max-width: 991px) {
            .sidebar { position: static; width: 100%; min-height: auto; }
            .main-wrapper { margin-left: 0; }
        }
    </style>
</head>
<body>

    {{-- Sidebar Kiri --}}
    <aside class="sidebar">
        <a href="{{ route('beranda') }}" class="text-decoration-none text-dark px-2">
            <div class="font-serif-noona fs-2 lh-1">noona.</div>
            <div style="font-size: 0.62rem; letter-spacing: 0.14em; color: #787067;">SALON BY CORTIS</div>
        </a>

        <div class="sidebar-label">Menu Utama</div>
        <a href="{{ route('pelanggan.dashboard') }}" class="sidebar-link active">
            <span>🏠</span> Dashboard
        </a>
        <a href="{{ route('reservasi.create') }}" class="sidebar-link">
            <span>✨</span> Buat Reservasi
        </a>
        <a href="{{ route('reservasi.riwayat') }}" class="sidebar-link">
            <span>📅</span> Reservasi Saya
        </a>

        <div class="sidebar-label">Eksplorasi Salon</div>
        <a href="{{ route('beranda') }}" class="sidebar-link">
            <span>🌿</span> Halaman Beranda
        </a>
        <a href="{{ route('beranda') }}#layanan" class="sidebar-link">
            <span>✂️</span> Katalog Layanan
        </a>
        <a href="{{ route('beranda') }}#stylist" class="sidebar-link">
            <span>💇‍♀️</span> Tim Stylist
        </a>
        <a href="{{ route('beranda') }}#ulasan" class="sidebar-link">
            <span>⭐</span> Ulasan Pelanggan
        </a>

        <div class="mt-auto pt-3 border-top" style="border-color: var(--noona-border) !important;">
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="sidebar-link w-100 border-0 bg-transparent text-start text-danger">
                    <span>🚪</span> Keluar Akun
                </button>
            </form>
        </div>
    </aside>

    {{-- Bagian Kanan --}}
    <div class="main-wrapper">
        {{-- Topbar --}}
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <input type="text" class="search-input" placeholder="Cari layanan atau jadwal...">
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('reservasi.riwayat') }}" class="text-decoration-none text-dark position-relative" title="Notifikasi">
                    🔔
                </a>
                <div class="d-flex align-items-center gap-2">
                    <div class="avatar-circle">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        <span class="status-dot"></span>
                    </div>
                    <div class="d-none d-sm-block">
                        <div class="fw-semibold lh-1" style="font-size: 0.85rem;">{{ Auth::user()->name }}</div>
                        <small style="font-size: 0.72rem; color: var(--noona-muted);">Member Noona</small>
                    </div>
                </div>
            </div>
        </header>

        {{-- Hero Banner --}}
        <section class="hero-banner">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h1 class="font-serif-noona display-5 mb-1">Halo, {{ Auth::user()->name }}!</h1>
                    <p class="mb-0" style="color: #575049; font-size: 0.92rem;">
                        Pantau jadwal perawatan, status pembayaran, dan riwayat kunjunganmu di satu tempat.
                    </p>
                </div>
                <a href="{{ route('reservasi.create') }}" class="btn-buat-janji">
                    + Buat Reservasi Baru
                </a>
            </div>
        </section>

        {{-- 4 Kartu Ringkasan (Overlapping Banner seperti Dash UI) --}}
        <section class="stats-container">
            <div class="row g-3">
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="fw-semibold" style="font-size: 0.88rem; color: #575049;">Total Reservasi</span>
                            <div class="stat-icon" style="background-color: #FCE8ED;">📅</div>
                        </div>
                        <div class="fs-2 fw-bold lh-1 mb-2">{{ $totalReservasi ?? 0 }}</div>
                        <small style="color: var(--noona-muted); font-size: 0.78rem;">Semua riwayat booking</small>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="fw-semibold" style="font-size: 0.88rem; color: #575049;">Jadwal Aktif</span>
                            <div class="stat-icon" style="background-color: #E3F1F8;">⏳</div>
                        </div>
                        <div class="fs-2 fw-bold lh-1 mb-2">{{ $jadwalAktif ?? 0 }}</div>
                        <small style="color: var(--noona-muted); font-size: 0.78rem;">Menunggu jadwal perawatan</small>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="fw-semibold" style="font-size: 0.88rem; color: #575049;">Perawatan Selesai</span>
                            <div class="stat-icon" style="background-color: #E6F2E2;">✨</div>
                        </div>
                        <div class="fs-2 fw-bold lh-1 mb-2">{{ $reservasiSelesai ?? 0 }}</div>
                        <small style="color: var(--noona-muted); font-size: 0.78rem;">Kunjungan telah selesai</small>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="fw-semibold" style="font-size: 0.88rem; color: #575049;">Status Member</span>
                            <div class="stat-icon" style="background-color: #F7EFE2;">👑</div>
                        </div>
                        <div class="fs-4 fw-bold lh-1 mb-2 pt-1">Reguler</div>
                        <small style="color: var(--noona-muted); font-size: 0.78rem;">Akun aktif terverifikasi</small>
                    </div>
                </div>
            </div>
        </section>

        {{-- Tabel Reservasi Aktif (Seperti Active Projects di Dash UI) --}}
        <section class="table-card">
            <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom" style="border-color: var(--noona-border) !important;">
                <h2 class="h6 fw-bold mb-0">Jadwal Perawatan Terbaru</h2>
                <a href="{{ route('reservasi.riwayat') }}" class="text-decoration-none fw-semibold" style="font-size: 0.82rem; color: #B86B7D;">
                    Lihat Semua →
                </a>
            </div>

            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Kode & Layanan</th>
                            <th>Stylist</th>
                            <th>Tanggal & Jam</th>
                            <th>Total Biaya</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarReservasi ?? [] as $item)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $item->layanan->nama_layanan ?? 'Perawatan Salon' }}</div>
                                    <small style="color: var(--noona-muted);">{{ $item->kode_reservasi }}</small>
                                </td>
                                <td>{{ $item->stylist->nama_stylist ?? '-' }}</td>
                                <td>
                                    <div>{{ \Carbon\Carbon::parse($item->tanggal_reservasi)->format('d M Y') }}</div>
                                    <small style="color: var(--noona-muted);">{{ $item->jam_reservasi }} WIB</small>
                                </td>
                                <td class="fw-semibold">Rp{{ number_format($item->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge rounded-pill px-3 py-2" style="background-color: #FCE8ED; color: #7A3B49; font-weight: 600;">
                                        {{ $item->status_reservasi }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('reservasi.riwayat') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5" style="color: var(--noona-muted);">
                                    Belum ada jadwal perawatan aktif. Klik <strong>+ Buat Reservasi Baru</strong> untuk mulai memesan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

</body>
</html>