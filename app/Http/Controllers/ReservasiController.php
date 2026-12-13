<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\Stylist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ReservasiController extends Controller
{
    public function create()
    {
        $layanan = Layanan::with('kategori')->where('status', 'Aktif')->get();
        $stylist = Stylist::where('status_kerja', 'Tersedia')->get();

        return view('public.booking', compact('layanan', 'stylist'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_layanan'        => 'required|exists:layanan,id_layanan',
            'id_stylist'        => 'required|exists:stylist,id_stylist',
            'tanggal_reservasi' => 'required|date|after_or_equal:today',
            'jam_reservasi'     => 'required',
            'addons'            => 'nullable|array',
            'catatan'           => 'nullable|string|max:500',
        ]);

        // Cek bentrok jadwal stylist
        $bentrok = Reservasi::where('id_stylist', $request->id_stylist)
            ->where('tanggal_reservasi', $request->tanggal_reservasi)
            ->where('jam_reservasi', $request->jam_reservasi)
            ->where('status_reservasi', '!=', 'Dibatalkan')
            ->exists();

        if ($bentrok) {
            return back()
                ->withInput()
                ->with('error', 'Maaf, stylist sudah memiliki jadwal pada tanggal dan jam tersebut. Silakan pilih waktu lain.');
        }

        $userId = Auth::user()->id_user ?? Auth::id();
        $layanan = Layanan::findOrFail($request->id_layanan);
        $kode = 'NN-' . date('dmy') . '-' . strtoupper(Str::random(3));

        // Hitung total harga dari layanan utama + add-on (jika dipilih)
        $totalHarga = $layanan->harga;
        $listAddon = [];

        if ($request->filled('addons')) {
            foreach ($request->addons as $item) {
                $bagian = explode('|', $item);
                $namaAddon = $bagian[0] ?? '';
                $hargaAddon = isset($bagian[1]) ? (int) $bagian[1] : 0;

                if ($namaAddon !== '') {
                    $totalHarga += $hargaAddon;
                    $listAddon[] = $namaAddon;
                }
            }
        }

        $catatanFinal = $request->catatan;
        if (!empty($listAddon)) {
            $infoAddon = 'Add-on: ' . implode(', ', $listAddon);
            $catatanFinal = $catatanFinal ? $infoAddon . ' | ' . $catatanFinal : $infoAddon;
        }

        $reservasi = Reservasi::create([
            'kode_reservasi'    => $kode,
            'id_user'           => $userId,
            'id_layanan'        => $layanan->id_layanan,
            'id_stylist'        => $request->id_stylist,
            'tanggal_reservasi' => $request->tanggal_reservasi,
            'jam_reservasi'     => $request->jam_reservasi,
            'total_harga'       => $totalHarga,
            'status_reservasi'  => 'Pending',
            'catatan'           => $catatanFinal,
        ]);

        Pembayaran::create([
            'id_reservasi'      => $reservasi->id_reservasi,
            'total_bayar'       => $totalHarga,
            'status_pembayaran' => 'Menunggu Verifikasi',
        ]);

        return redirect()->route('reservasi.riwayat')
            ->with('success', 'Reservasi berhasil dibuat dengan kode ' . $kode . '! Silakan selesaikan pembayaran.');
    }

    public function riwayat()
    {
        $userId = Auth::user()->id_user ?? Auth::id();
        $riwayat = Reservasi::with(['layanan', 'stylist', 'pembayaran'])
            ->where('id_user', $userId)
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('public.riwayat', compact('riwayat'));
    }

    public function batal($id)
    {
        $userId = Auth::user()->id_user ?? Auth::id();
        $reservasi = Reservasi::where('id_reservasi', $id)
            ->where('id_user', $userId)
            ->firstOrFail();

        $reservasi->update(['status_reservasi' => 'Dibatalkan']);

        return back()->with('success', 'Reservasi berhasil dibatalkan.');
    }
}