<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Noona Salon by Cortis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { background-color: #FAF7F2; color: #231F20; font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; }
        .serif { font-family: 'Playfair Display', serif; }
        .left-panel { background: linear-gradient(180deg, #DCF0FA 0%, #F4EFE6 100%); min-height: 100vh; padding: 48px; }
        .right-panel { background-color: #FAF7F2; min-height: 100vh; padding: 40px 48px; }
        .card-register { background: #FFFFFF; border: 1px solid #E6DFD5; border-radius: 24px; padding: 36px; }
        .btn-pink { background-color: #F4C2C2; color: #231F20; border: 1px solid #231F20; border-radius: 50px; font-weight: 600; padding: 11px 24px; }
        .btn-pink:hover { background-color: #231F20; color: #fff; }
        .form-control { border-radius: 12px; border: 1px solid #E0D8CE; padding: 10px 14px; }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0">
            {{-- Panel Kiri --}}
            <div class="col-lg-6 left-panel d-none d-lg-flex flex-column justify-content-between">
                <div>
                    <a href="{{ route('beranda') }}" class="text-decoration-none text-dark serif fs-3 fw-bold lh-1">
                        noona.<span class="d-block text-muted fw-normal" style="font-family:'Plus Jakarta Sans'; font-size: 0.6rem; letter-spacing: 2px;">SALON BY CORTIS</span>
                    </a>
                </div>
                <div class="my-auto py-4" style="max-width: 480px;">
                    <div class="text-uppercase text-muted mb-2" style="font-size: 0.7rem; letter-spacing: 2px;">DI BALIK SETIAP HARI YANG CANTIK</div>
                    <h1 class="display-3 serif fw-bold mb-3" style="line-height: 1.05;">welcome back,<br>cantik.</h1>
                    <p class="text-muted small mb-4">Satu akun untuk merawat diri, memilih penata favorit, dan menyimpan setiap janji cantikmu.</p>
                    <div class="rounded-4 overflow-hidden shadow-sm border border-4 border-white" style="height: 270px;">
                        <img src="https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?auto=format&fit=crop&w=800&q=80" alt="Interior Salon" class="w-100 h-100 object-fit-cover">
                    </div>
                </div>
                <div class="text-muted small">Noona Salon by Cortis · Bandung</div>
            </div>

            {{-- Panel Kanan --}}
            <div class="col-lg-6 right-panel d-flex flex-column justify-content-center">
                <div class="mx-auto w-100" style="max-width: 470px;">
                    <a href="{{ route('beranda') }}" class="text-decoration-none text-muted small d-inline-block mb-3">← Kembali ke situs publik</a>

                    <div class="card-register shadow-sm">
                        <div class="text-uppercase text-muted mb-1" style="font-size: 0.68rem; letter-spacing: 2px;">AKUN PELANGGAN BARU</div>
                        <h2 class="display-6 serif fw-bold mb-1">jadi teman Noona.</h2>
                        <p class="text-muted small mb-4">Daftar untuk membuat reservasi pertamamu.</p>

                        @if($errors->any())
                            <div class="p-3 rounded-3 mb-3 small" style="background-color: #FADBD8; border: 1px solid #F1948A; color: #78281F;">
                                <strong>Periksa kembali data kamu.</strong><br>
                                Perbaiki kolom bertanda merah sebelum mendaftar.
                            </div>
                        @endif

                        <form action="{{ route('register.post') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nama lengkap *</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Email *</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nomor telepon *</label>
                                <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp') }}" required>
                                @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Kata sandi *</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Konfirmasi kata sandi *</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>

                            <div class="form-check mb-4 small">
                                <input class="form-check-input" type="checkbox" id="agree" required checked>
                                <label class="form-check-label text-muted" for="agree">
                                    Saya menyetujui ketentuan reservasi dan kebijakan privasi Noona.
                                </label>
                            </div>

                            <button type="submit" class="btn btn-pink w-100 mb-3">Daftar sekarang</button>
                        </form>

                        <div class="small text-muted">
                            Sudah punya akun? <a href="{{ route('login') }}" class="text-dark fw-bold text-decoration-underline">Masuk</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
