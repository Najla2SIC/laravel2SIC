<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Stylist;
use App\Models\Reservasi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ReservasiController extends Controller
{
    // Menampilkan halaman form buat reservasi (/reservasi/buat)
    public function create()
    {
        $layanan = Layanan::with('kategori')->where('status', 'Aktif')->get();
        $stylist = Stylist::where('status_kerja', 'Tersedia')->get();

        return view('public.booking', compact('layanan', 'stylist'));
    }

    // Menyimpan data reservasi baru
    public function store(Request $request)
    {
        $request->validate([
            'id_layanan'        => 'required|exists:layanan,id_layanan',
            'id_stylist'        => 'required|exists:stylist,id_stylist',
            'tanggal_reservasi' => 'required|date|after_or_equal:today',
            'jam_reservasi'     => 'required',
            'catatan'           => 'nullable|string',
        ]);

        // Cek anti double-booking (bentrok jadwal stylist)
        $bentrok = Reservasi::where('id_stylist', $request->id_stylist)
            ->where('tanggal_reservasi', $request->tanggal_reservasi)
            ->where('jam_reservasi', $request->jam_reservasi)
            ->whereNotIn('status_reservasi', ['Dibatalkan'])
            ->exists();

        if ($bentrok) {
            return back()->withInput()->with('error', 'Maaf, stylist sudah terisi pada tanggal dan jam tersebut. Silakan pilih jam lain.');
        }

        $layanan = Layanan::findOrFail($request->id_layanan);
        $kode = 'NN-' . date('dmy') . '-' . strtoupper(Str::random(3));

        $reservasi = Reservasi::create([
            'kode_reservasi'    => $kode,
            'id_user'           => Auth::id(),
            'id_layanan'        => $layanan->id_layanan,
            'id_stylist'        => $request->id_stylist,
            'tanggal_reservasi' => $request->tanggal_reservasi,
            'jam_reservasi'     => $request->jam_reservasi,
            'total_durasi'      => $layanan->durasi,
            'biaya_pemesanan'   => 0,
            'total_harga'       => $layanan->harga,
            'status_reservasi'  => 'Menunggu Pembayaran',
            'catatan'           => $request->catatan,
        ]);

        Pembayaran::create([
            'id_reservasi'      => $reservasi->id_reservasi,
            'metode_pembayaran' => 'Transfer Bank',
            'total_bayar'       => $layanan->harga,
            'status_pembayaran' => 'Belum Bayar',
        ]);

        return redirect()->route('reservasi.pembayaran', $reservasi->kode_reservasi);
    }

    // Menampilkan halaman pembayaran
    public function pembayaran($kode)
    {
        $reservasi = Reservasi::with(['layanan', 'stylist', 'pembayaran'])
            ->where('kode_reservasi', $kode)
            ->where('id_user', Auth::id())
            ->firstOrFail();

        return view('public.pembayaran', compact('reservasi'));
    }

    // Proses upload bukti transfer
    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $reservasi = Reservasi::where('id_reservasi', $id)
            ->where('id_user', Auth::id())
            ->firstOrFail();

        $file = $request->file('bukti_pembayaran');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/bukti'), $namaFile);

        $reservasi->pembayaran->update([
            'bukti_pembayaran'  => 'uploads/bukti/' . $namaFile,
            'tanggal_upload'    => now(),
            'status_pembayaran' => 'Menunggu Verifikasi',
        ]);

        $reservasi->update([
            'status_reservasi' => 'Menunggu Verifikasi',
        ]);

        return back()->with('success', 'Tim Noona akan memverifikasi dalam maksimal 1 jam pada jam operasional.');
    }

    // Menampilkan halaman riwayat reservasi pelanggan
    public function riwayat()
    {
        $riwayat = Reservasi::with(['layanan', 'stylist', 'pembayaran'])
            ->where('id_user', Auth::id())
            ->latest()
            ->paginate(10);

        return view('public.riwayat', compact('riwayat'));
    }
    public function dashboard()
    {
        $userId = Auth::user()->id_user ?? Auth::id();

        $reservasiMendatang = \App\Models\Reservasi::with(['layanan', 'stylist', 'pembayaran'])
            ->where('id_user', $userId)
            ->whereIn('status_reservasi', ['Pending', 'Dikonfirmasi'])
            ->orderBy('tanggal_reservasi', 'asc')
            ->first();

        return view('pelanggan.dashboard', compact('reservasiMendatang'));
    }
}
