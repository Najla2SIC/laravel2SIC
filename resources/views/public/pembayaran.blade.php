<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran — Noona Salon by Cortis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { background-color: #FAF7F2; color: #231F20; font-family: 'Plus Jakarta Sans', sans-serif; }
        .serif { font-family: 'Playfair Display', serif; }
        .card-salon { background: #FFFFFF; border: 1px solid #E6DFD5; border-radius: 20px; }
        .summary-box { background: #F5EFE6; border: 1px solid #E0D6C8; border-radius: 22px; padding: 24px; }
        .btn-pink { background-color: #F4C2C2; color: #231F20; border: 1px solid #231F20; border-radius: 50px; font-weight: 600; padding: 10px 24px; }
        .upload-zone { background-color: #EBF5E6; border: 1px dashed #82B366; border-radius: 16px; padding: 24px; text-align: center; }
    </style>
</head>
<body>
    <nav class="navbar py-3 border-bottom bg-white">
        <div class="container">
            <a class="navbar-brand serif fs-3 fw-bold lh-1" href="{{ route('beranda') }}">noona.</a>
            <a href="{{ route('reservasi.riwayat') }}" class="text-decoration-none text-dark small">Reservasi Saya</a>
        </div>
    </nav>

    <div class="container my-5">
        <h1 class="display-5 serif fw-bold mb-1">janji cantikmu hampir siap.</h1>
        <p class="text-muted small mb-4">Selesaikan pembayaran dan unggah bukti transfer agar jadwalmu dapat kami konfirmasi.</p>

        @if(session('success'))
            <div class="p-3 rounded-4 mb-4 d-flex justify-content-between align-items-center" style="background-color: #EBF5E6; border: 1px solid #B7D9A7;">
                <div class="small">
                    <strong>✓ Bukti transfer sudah kami terima.</strong><br>
                    {{ session('success') }}
                </div>
                <span class="badge rounded-pill bg-white text-dark border px-3 py-2">● Menunggu Verifikasi</span>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-lg-8">
                {{-- Transfer Bank --}}
                <div class="card-salon p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="fw-bold mb-1">Transfer bank</h5>
                            <p class="text-muted small mb-0">Gunakan kode reservasi pada berita transfer agar mudah kami temukan.</p>
                        </div>
                        <div class="text-end">
                            <div class="text-muted" style="font-size: 0.68rem;">KODE RESERVASI</div>
                            <div class="fw-bold">{{ $reservasi->kode_reservasi }}</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center my-3">
                        <div>
                            <div class="small text-muted">Bank BCA</div>
                            <div class="fs-3 fw-bold" id="no-rek">123 456 7890</div>
                            <div class="small text-muted">a.n. Noona Salon by Cortis</div>
                        </div>
                        <button type="button" onclick="navigator.clipboard.writeText('1234567890'); alert('Nomor rekening disalin!')" class="btn btn-outline-dark rounded-pill btn-sm px-3">Salin rekening</button>
                    </div>

                    <div class="p-3 rounded-3 d-flex justify-content-between align-items-center" style="background-color: #F5EFE6;">
                        <span class="small">Nominal transfer</span>
                        <span class="fs-5 fw-bold">Rp{{ number_format($reservasi->total_harga, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- Upload Bukti --}}
                <div class="card-salon p-4 mb-4">
                    <h5 class="fw-bold mb-3">Bukti pembayaran</h5>
                    <form action="{{ route('reservasi.upload', $reservasi->id_reservasi) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="upload-zone mb-3">
                            <input type="file" name="bukti_pembayaran" class="form-control mb-2 @error('bukti_pembayaran') is-invalid @enderror" required>
                            <div class="text-muted small">Format JPG/PNG/PDF, maksimal 2MB</div>
                            @error('bukti_pembayaran') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('reservasi.riwayat') }}" class="btn btn-pink">Lihat reservasi saya →</a>
                            <button type="submit" class="btn btn-dark rounded-pill px-4">Unggah Bukti</button>
                        </div>
                    </form>
                </div>

                {{-- Langkah Setelah Pembayaran --}}
                <div class="card-salon p-4 small">
                    <h6 class="fw-bold mb-3">Setelah pembayaran, apa selanjutnya?</h6>
                    <div class="mb-2"><strong>1. Verifikasi oleh tim Noona</strong> — Kami mencocokkan bukti dengan mutasi rekening.</div>
                    <div class="mb-2"><strong>2. Konfirmasi dikirim ke kamu</strong> — Simpan kode reservasi dan tunjukkan saat datang.</div>
                    <div><strong>3. Datang dan nikmati perawatan</strong> — {{ $reservasi->tanggal_reservasi }} · {{ substr($reservasi->jam_reservasi, 0, 5) }} WIB.</div>
                </div>
            </div>

            {{-- Sidebar Ringkasan --}}
            <div class="col-lg-4">
                <div class="summary-box mb-3">
                    <div class="text-uppercase text-muted mb-1" style="font-size: 0.68rem; letter-spacing: 2px;">PILIHAN CANTIKMU</div>
                    <h4 class="serif fw-bold mb-3">Ringkasan reservasi</h4>
                    <div class="fw-bold">{{ $reservasi->layanan->nama_layanan }}</div>
                    <div class="text-muted small mb-2">Bersama {{ $reservasi->stylist->nama_stylist }} · {{ $reservasi->layanan->durasi }} menit</div>
                    <div class="small fw-semibold mb-3">{{ $reservasi->tanggal_reservasi }} · {{ substr($reservasi->jam_reservasi, 0, 5) }} WIB</div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Total pembayaran</span>
                        <span class="fs-4 fw-bold">Rp{{ number_format($reservasi->total_harga, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="card-salon p-4 small">
                    <div class="text-uppercase text-muted mb-1" style="font-size: 0.68rem;">ATAS NAMA</div>
                    <div class="fw-bold">{{ Auth::user()->name }}</div>
                    <div class="text-muted">{{ Auth::user()->no_hp }}</div>
                    <div class="text-muted">{{ Auth::user()->email }}</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
