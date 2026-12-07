<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Noona Salon by Cortis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { background-color: #FAF7F2; color: #231F20; font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; }
        .serif { font-family: 'Playfair Display', serif; }
        .left-panel { background: linear-gradient(180deg, #DCF0FA 0%, #F4EFE6 100%); min-height: 100vh; padding: 48px; }
        .right-panel { background-color: #FAF7F2; min-height: 100vh; padding: 48px; }
        .btn-pink { background-color: #F4C2C2; color: #231F20; border: 1px solid #231F20; border-radius: 50px; font-weight: 600; padding: 12px 24px; }
        .btn-pink:hover { background-color: #231F20; color: #fff; }
        .form-control { border-radius: 12px; border: 1px solid #E0D8CE; padding: 11px 14px; }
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
                    <p class="text-muted small mb-4">Satu akun untuk memilih perawatan, mengatur reservasi, dan menikmati pengalaman Noona.</p>
                    <div class="rounded-4 overflow-hidden shadow-sm border border-4 border-white" style="height: 270px;">
                        <img src="https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?auto=format&fit=crop&w=800&q=80" alt="Interior Salon" class="w-100 h-100 object-fit-cover">
                    </div>
                </div>
                <div class="text-muted small">Noona Salon by Cortis · Bandung</div>
            </div>

            {{-- Panel Kanan --}}
            <div class="col-lg-6 right-panel d-flex flex-column justify-content-center">
                <div class="mx-auto w-100" style="max-width: 430px;">
                    <a href="{{ route('beranda') }}" class="text-decoration-none text-muted small d-inline-block mb-4">← Kembali ke situs publik</a>

                    <div class="text-uppercase text-muted mb-1" style="font-size: 0.7rem; letter-spacing: 2px;">MASUK SEBAGAI PELANGGAN / ADMIN</div>
                    <h2 class="display-5 serif fw-bold mb-2" style="line-height: 1.1;">selamat datang<br>kembali.</h2>
                    <p class="text-muted small mb-4">Masuk sebagai pelanggan atau admin untuk melanjutkan.</p>

                    @if(session('error'))
                        <div class="p-3 rounded-3 mb-3 small" style="background-color: #FADBD8; border: 1px solid #F1948A; color: #78281F;">
                            <strong>Email atau kata sandi belum sesuai.</strong><br>
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Kata sandi</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4 small">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label text-muted" for="remember">Ingat saya</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-pink w-100 mb-3">Masuk ke dashboard →</button>
                    </form>

                    <div class="p-3 rounded-3 bg-white border small text-muted mb-3">
                        Akun pelanggan dan admin diarahkan ke dashboard sesuai peran. Jaga kerahasiaan kata sandimu.
                    </div>

                    <div class="small text-muted">
                        Belum punya akun? <a href="{{ route('register') }}" class="text-dark fw-bold text-decoration-underline">Daftar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
