@extends('layouts.admin.app')

@section('content')
<nav aria-label="breadcrumb" class="mb-2">
    <ol class="breadcrumb mb-0" style="font-size: 0.8rem;">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted text-decoration-none"><i class="bi bi-house-door-fill"></i></a></li>
        <li class="breadcrumb-item active text-dark fw-medium">Ulasan</li>
    </ol>
</nav>

<div class="mb-4">
    <h1 class="font-serif-noona display-6 mb-0">ulasan teman Noona.</h1>
    <p class="text-muted mb-0" style="font-size: 0.82rem;">Pantau rating kepuasan dan masukan dari pelanggan setelah perawatan.</p>
</div>

<div class="noona-card p-4">
    <div class="table-responsive">
        <table class="table noona-table mb-0">
            <thead>
                <tr>
                    <th>KODE RESERVASI</th>
                    <th>PELANGGAN</th>
                    <th>RATING</th>
                    <th>KOMENTAR</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ulasans as $u)
                <tr>
                    <td class="fw-semibold">{{ $u->kode_reservasi ?? '-' }}</td>
                    <td>{{ $u->nama_pelanggan ?? '-' }}</td>
                    <td>⭐ {{ $u->rating }}/5</td>
                    <td>{{ $u->komentar ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada ulasan dari pelanggan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $ulasans->links('pagination::bootstrap-5') }}</div>
</div>
@endsection