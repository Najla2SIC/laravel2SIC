<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Reservasi — Noona Salon by Cortis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { background-color: #FAF7F2; color: #231F20; font-family: 'Plus Jakarta Sans', sans-serif; }
        .serif { font-family: 'Playfair Display', serif; }
        .step-pill { background: #FFFFFF; border: 1px solid #E6DFD5; border-radius: 14px; padding: 12px 16px; font-size: 0.85rem; transition: all 0.2s ease; }
        .step-pill.active { background: #FADCE0; border-color: #231F20; font-weight: 600; }
        .step-num { display: inline-flex; width: 22px; height: 22px; border-radius: 50%; background: #6c757d; color: #fff; font-size: 0.72rem; align-items: center; justify-content: center; margin-right: 6px; }
        .step-pill.active .step-num { background: #231F20; }
        .card-salon { background: #FFFFFF; border: 1px solid #E6DFD5; border-radius: 20px; }
        .summary-box { background: #F5EFE6; border: 1px solid #E0D6C8; border-radius: 22px; padding: 24px; position: sticky; top: 24px; }
        .btn-pink { background-color: #F4C2C2; color: #231F20; border: 1px solid #231F20; border-radius: 50px; font-weight: 600; padding: 11px 24px; }
        .btn-pink:hover { background-color: #231F20; color: #fff; }
        .radio-card, .addon-card { cursor: pointer; }
        .radio-card input:checked + .card-select,
        .addon-card input:checked + .card-select { border: 2px solid #231F20; background-color: #F2F7EE; }
        .stylist-card { transition: all 0.2s ease; }
        .stylist-card.auto-selected { border: 2px solid #231F20; background-color: #F2F7EE; }
        .stylist-card.auto-dimmed { opacity: 0.45; }
    </style>
</head>
<body>
    <nav class="navbar py-3 border-bottom bg-white">
        <div class="container">
            <a class="navbar-brand serif fs-3 fw-bold lh-1" href="{{ route('beranda') }}">
                noona.<span class="d-block text-muted fw-normal" style="font-family:'Plus Jakarta Sans'; font-size: 0.6rem; letter-spacing: 2px;">SALON BY CORTIS</span>
            </a>
            <div class="d-flex align-items-center gap-4 small">
                <a href="{{ route('beranda') }}" class="text-decoration-none text-dark">Beranda</a>
                <a href="{{ route('reservasi.riwayat') }}" class="text-decoration-none text-dark">Reservasi Saya</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h1 class="display-5 serif fw-bold mb-4">pilih layanan yang ingin kamu lakukan hari ini.</h1>

        {{-- Progress Bar 5 Langkah --}}
        <div class="row g-2 mb-4">
            <div class="col"><div class="step-pill active" id="step-layanan"><span class="step-num">1</span>Layanan</div></div>
            <div class="col"><div class="step-pill" id="step-stylist"><span class="step-num">2</span>Stylist</div></div>
            <div class="col"><div class="step-pill" id="step-addon"><span class="step-num">3</span>Add-on</div></div>
            <div class="col"><div class="step-pill" id="step-jadwal"><span class="step-num">4</span>Kalender</div></div>
            <div class="col"><div class="step-pill" id="step-konfirmasi"><span class="step-num">5</span>Konfirmasi</div></div>
        </div>

        @if(session('error'))
            <div class="alert alert-danger rounded-4">{{ session('error') }}</div>
        @endif

        <form action="{{ route('reservasi.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id_stylist" id="input-id-stylist" required>

            <div class="row g-4">
                <div class="col-lg-8">
                    {{-- Step 1: Pilih Perawatan Utama --}}
                    <div class="card-salon p-4 mb-4">
                        <h5 class="serif fw-bold mb-3">01 · Pilih Perawatan Utama</h5>
                        <div class="row g-3">
                            @foreach($layanan as $l)
                            <div class="col-md-6">
                                <label class="radio-card w-100">
                                    <input type="radio" name="id_layanan" value="{{ $l->id_layanan }}" class="d-none layanan-radio"
                                           data-nama="{{ $l->nama_layanan }}"
                                           data-kategori="{{ $l->kategori->nama_kategori ?? '' }}"
                                           data-harga="{{ $l->harga }}"
                                           data-durasi="{{ $l->durasi }}" required>
                                    <div class="card-salon card-select p-3 h-100">
                                        <div class="d-flex justify-content-between text-muted" style="font-size:0.72rem;">
                                            <span>{{ strtoupper($l->kategori->nama_kategori ?? 'PERAWATAN') }}</span>
                                            <span>{{ $l->durasi }} mnt</span>
                                        </div>
                                        <div class="fw-bold my-1">{{ $l->nama_layanan }}</div>
                                        <p class="text-muted small mb-2">{{ Str::limit($l->deskripsi, 55) }}</p>
                                        <div class="fw-bold">Rp{{ number_format($l->harga, 0, ',', '.') }}</div>
                                    </div>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Step 2: Stylist yang Menangani --}}
                    <div class="card-salon p-4 mb-4">
                        <h5 class="serif fw-bold mb-2">02 · Stylist yang Menangani</h5>
                        <p class="text-muted small mb-3" id="stylist-helper-text">
                            Stylist ahli akan disesuaikan dengan perawatan yang kamu pilih.
                        </p>

                        <div class="row g-2">
                            @foreach($stylist as $s)
                            <div class="col-12">
                                <div class="card-salon p-3 d-flex justify-content-between align-items-center stylist-card"
                                     data-id="{{ $s->id_stylist }}"
                                     data-nama="{{ $s->nama_stylist }}"
                                     data-spesialisasi="{{ strtolower($s->spesialisasi) }}">
                                    <div>
                                        <div class="fw-bold">{{ $s->nama_stylist }}</div>
                                        <div class="text-muted small">{{ $s->spesialisasi }} · ★ 4,9</div>
                                    </div>
                                    <span class="badge bg-light text-muted border rounded-pill px-3 py-2 stylist-badge">
                                        Sesuai Perawatan
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Step 3: Perawatan Tambahan (Add-on) --}}
                    <div class="card-salon p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <h5 class="serif fw-bold mb-0">03 · Perawatan Tambahan (Add-on)</h5>
                            <span class="text-muted small">Opsional</span>
                        </div>
                        <p class="text-muted small mb-3">Lengkapi sesi perawatanmu dengan sentuhan ekstra (bisa pilih lebih dari satu atau lewati).</p>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="addon-card w-100 h-100">
                                    <input type="checkbox" name="addons[]" value="Keratin Hair Mask|65000|20" class="d-none addon-checkbox" data-nama="Keratin Hair Mask" data-harga="65000">
                                    <div class="card-salon card-select p-3 h-100">
                                        <div class="d-flex justify-content-between text-muted" style="font-size:0.72rem;"><span>ADD-ON</span><span>+20 mnt</span></div>
                                        <div class="fw-bold my-1">Keratin Hair Mask</div>
                                        <p class="text-muted small mb-2">Masker nutrisi mendalam agar rambut ekstra lembut dan berkilau.</p>
                                        <div class="fw-bold">+Rp65.000</div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="addon-card w-100 h-100">
                                    <input type="checkbox" name="addons[]" value="Scalp Detox & Mist|70000|20" class="d-none addon-checkbox" data-nama="Scalp Detox & Mist" data-harga="70000">
                                    <div class="card-salon card-select p-3 h-100">
                                        <div class="d-flex justify-content-between text-muted" style="font-size:0.72rem;"><span>ADD-ON</span><span>+20 mnt</span></div>
                                        <div class="fw-bold my-1">Scalp Detox & Mist</div>
                                        <p class="text-muted small mb-2">Pembersihan kulit kepala dengan uap hangat agar segar dan ringan.</p>
                                        <div class="fw-bold">+Rp70.000</div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="addon-card w-100 h-100">
                                    <input type="checkbox" name="addons[]" value="Cuticle & Hand Spa|50000|15" class="d-none addon-checkbox" data-nama="Cuticle & Hand Spa" data-harga="50000">
                                    <div class="card-salon card-select p-3 h-100">
                                        <div class="d-flex justify-content-between text-muted" style="font-size:0.72rem;"><span>ADD-ON</span><span>+15 mnt</span></div>
                                        <div class="fw-bold my-1">Cuticle & Hand Spa</div>
                                        <p class="text-muted small mb-2">Perawatan kutikula intensif lengkap dengan scrub dan krim pelembap.</p>
                                        <div class="fw-bold">+Rp50.000</div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <label class="addon-card w-100 h-100">
                                    <input type="checkbox" name="addons[]" value="False Eyelashes|55000|15" class="d-none addon-checkbox" data-nama="False Eyelashes" data-harga="55000">
                                    <div class="card-salon card-select p-3 h-100">
                                        <div class="d-flex justify-content-between text-muted" style="font-size:0.72rem;"><span>ADD-ON</span><span>+15 mnt</span></div>
                                        <div class="fw-bold my-1">False Eyelashes</div>
                                        <p class="text-muted small mb-2">Pemasangan bulu mata natural untuk menyempurnakan riasan.</p>
                                        <div class="fw-bold">+Rp55.000</div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Step 4: Jadwal & Catatan --}}
                    <div class="card-salon p-4">
                        <h5 class="serif fw-bold mb-3">04 · Pilih Jadwal & Catatan</h5>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Tanggal Kunjungan</label>
                                <input type="date" name="tanggal_reservasi" id="input-tanggal" class="form-control rounded-3" min="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Jam Operasional (WIB)</label>
                                <select name="jam_reservasi" id="input-jam" class="form-select rounded-3" required>
                                    <option value="09:00:00">09.00 WIB</option>
                                    <option value="10:00:00">10.00 WIB</option>
                                    <option value="11:30:00">11.30 WIB</option>
                                    <option value="13:00:00">13.00 WIB</option>
                                    <option value="15:30:00">15.30 WIB</option>
                                    <option value="16:00:00">16.00 WIB</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="form-label small fw-semibold">Catatan untuk Stylist (Opsional)</label>
                            <textarea name="catatan" rows="2" class="form-control rounded-3"></textarea>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Ringkasan Reservasi --}}
                <div class="col-lg-4">
                    <div class="summary-box">
                        <div class="text-uppercase text-muted mb-1" style="font-size: 0.68rem; letter-spacing: 2px;">PILIHAN CANTIKMU</div>
                        <h4 class="serif fw-bold mb-3">Ringkasan reservasi</h4>

                        <div class="rounded-4 overflow-hidden mb-3" style="height: 130px;">
                            <img src="https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=600&q=80" alt="Preview" class="w-100 h-100 object-fit-cover">
                        </div>

                        <div class="mb-3 small">
                            <div class="fw-bold fs-6" id="sum-layanan">Belum memilih layanan</div>
                            <div class="text-muted mt-1" id="sum-stylist">Stylist: -</div>
                            <div class="text-muted mt-1" id="sum-addon" style="display: none;"></div>
                            <div class="text-muted" id="sum-jadwal">Jadwal: -</div>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Biaya pemesanan</span>
                            <span>Rp0</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center my-3">
                            <span class="fw-semibold">Total pembayaran</span>
                            <span class="fs-4 fw-bold" id="sum-total">Rp0</span>
                        </div>

                        <button type="submit" class="btn btn-pink w-100">Konfirmasi Reservasi →</button>
                        <p class="text-muted text-center mt-2 mb-0" style="font-size: 0.72rem;">
                            Tidak ada biaya tambahan. Reservasi dikonfirmasi setelah pembayaran diverifikasi.
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        let hargaLayananUtama = 0;

        function hitungTotalPembayaran() {
            let totalAddon = 0;
            const namaAddonTerpilih = [];

            document.querySelectorAll('.addon-checkbox:checked').forEach(cb => {
                totalAddon += Number(cb.dataset.harga);
                namaAddonTerpilih.push(cb.dataset.nama);
            });

            const totalSemua = hargaLayananUtama + totalAddon;
            document.getElementById('sum-total').innerText = 'Rp' + totalSemua.toLocaleString('id-ID');

            const sumAddonEl = document.getElementById('sum-addon');
            const stepAddonEl = document.getElementById('step-addon');

            if (namaAddonTerpilih.length > 0) {
                sumAddonEl.style.display = 'block';
                sumAddonEl.innerText = '+ Add-on: ' + namaAddonTerpilih.join(', ');
                stepAddonEl.classList.add('active');
            } else {
                sumAddonEl.style.display = 'none';
                sumAddonEl.innerText = '';
                stepAddonEl.classList.remove('active');
            }
        }

        function cariStylistSesuaiLayanan(namaLayanan, kategoriLayanan) {
            const teks = (namaLayanan + ' ' + kategoriLayanan).toLowerCase();
            const cards = Array.from(document.querySelectorAll('.stylist-card'));

            let targetSpesialisasi = '';
            if (teks.includes('haircut') || teks.includes('styling') || teks.includes('potong')) {
                targetSpesialisasi = 'potong';
            } else if (teks.includes('coloring') || teks.includes('spa') || teks.includes('treatment') || teks.includes('warna')) {
                targetSpesialisasi = 'pewarnaan';
            } else if (teks.includes('nail') || teks.includes('manicure') || teks.includes('pedicure') || teks.includes('kuku')) {
                targetSpesialisasi = 'kuku';
            } else if (teks.includes('make up') || teks.includes('makeup') || teks.includes('rias')) {
                targetSpesialisasi = 'make up';
            }

            let terpilih = cards.find(c => targetSpesialisasi && c.dataset.spesialisasi.includes(targetSpesialisasi)) || cards[0];

            cards.forEach(card => {
                const badge = card.querySelector('.stylist-badge');
                if (terpilih && card === terpilih) {
                    card.classList.add('auto-selected');
                    card.classList.remove('auto-dimmed');
                    badge.className = 'badge bg-dark text-white rounded-pill px-3 py-2 stylist-badge';
                    badge.innerText = '✓ Terpilih';
                } else {
                    card.classList.remove('auto-selected');
                    card.classList.add('auto-dimmed');
                    badge.className = 'badge bg-light text-muted border rounded-pill px-3 py-2 stylist-badge';
                    badge.innerText = 'Spesialisasi Lain';
                }
            });

            if (terpilih) {
                document.getElementById('input-id-stylist').value = terpilih.dataset.id;
                document.getElementById('sum-stylist').innerText = 'Bersama ' + terpilih.dataset.nama;
                document.getElementById('stylist-helper-text').innerHTML =
                    'Perawatan ini akan ditangani oleh <strong>' + terpilih.dataset.nama + '</strong>.';
                document.getElementById('step-stylist').classList.add('active');
                cekLangkahKonfirmasi();
            }
        }

        document.querySelectorAll('.layanan-radio').forEach(el => {
            el.addEventListener('change', function() {
                hargaLayananUtama = Number(this.dataset.harga);
                document.getElementById('sum-layanan').innerText = this.dataset.nama + ' (' + this.dataset.durasi + ' mnt)';

                hitungTotalPembayaran();
                cariStylistSesuaiLayanan(this.dataset.nama, this.dataset.kategori);
            });
        });

        document.querySelectorAll('.addon-checkbox').forEach(el => {
            el.addEventListener('change', hitungTotalPembayaran);
        });

        document.getElementById('input-tanggal').addEventListener('change', updateJadwal);
        document.getElementById('input-jam').addEventListener('change', updateJadwal);

        function updateJadwal() {
            const tgl = document.getElementById('input-tanggal').value;
            const jam = document.getElementById('input-jam').value.substring(0, 5);
            if (tgl) {
                document.getElementById('sum-jadwal').innerText = tgl + ' · ' + jam + ' WIB';
                document.getElementById('step-jadwal').classList.add('active');
                cekLangkahKonfirmasi();
            }
        }

        function cekLangkahKonfirmasi() {
            const sudahLayanan = document.getElementById('input-id-stylist').value !== '';
            const sudahTanggal = document.getElementById('input-tanggal').value !== '';
            if (sudahLayanan && sudahTanggal) {
                document.getElementById('step-konfirmasi').classList.add('active');
            }
        }
    </script>
</body>
</html>