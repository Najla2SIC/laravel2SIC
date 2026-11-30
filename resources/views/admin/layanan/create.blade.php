@extends('layouts.admin.app')

@section('content')
<div class="mb-4">
    <h1 class="font-serif-noona display-6 mb-0">tambah layanan baru.</h1>
    <p class="text-muted mb-0" style="font-size: 0.82rem;">Isi detail perawatan baru untuk ditampilkan di katalog Noona Salon.</p>
</div>

<div class="noona-card p-4" style="max-width: 650px;">
    <form action="{{ route('admin.layanan.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label small fw-semibold">Nama Layanan</label>
            <input type="text" name="nama_layanan" class="form-control" placeholder="Contoh: Potong & Tata Rambut" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-semibold">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="form-control" placeholder="Deskripsi singkat layanan..."></textarea>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-6">
                <label class="form-label small fw-semibold">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" placeholder="150000" required>
            </div>
            <div class="col-6">
                <label class="form-label small fw-semibold">Durasi (Menit)</label>
                <input type="number" name="durasi" class="form-control" value="60" required>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.layanan.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-noona-pink px-4">Simpan Layanan</button>
        </div>
    </form>
</div>
@endsection