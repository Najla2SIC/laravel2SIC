<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noona Salon by Cortis — Ruang Pengelola</title>
    @include('layouts.admin.css')
</head>
<body>
    @include('layouts.admin.sidebar')

    <div class="noona-main">
        @include('layouts.admin.header')

        <main class="flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success rounded-4 border-0 shadow-sm mb-3" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="noona-card mt-4 px-4 py-3 d-flex justify-content-between align-items-center text-muted" style="font-size: 0.8rem;">
            <span>© 2026 Noona Salon by Cortis</span>
            <div class="d-flex gap-3">
                <span>Dashboard</span>
                <span>Layanan</span>
                <span>Pembayaran</span>
            </div>
        </footer>
    </div>

    @include('layouts.admin.js')
</body>
</html>