<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Reservasi;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalReservasi = Reservasi::count();
        $pendapatan = Schema::hasTable('pembayaran')
            ? DB::table('pembayaran')->where('status_pembayaran', 'Lunas')->sum('total_bayar')
            : 0;
        $menungguVerifikasi = Schema::hasTable('pembayaran')
            ? DB::table('pembayaran')->where('status_pembayaran', 'Menunggu Verifikasi')->count()
            : 0;
        $pelangganBaru = User::where('role', 'pelanggan')->count();

        $query = Reservasi::with(['user', 'layanan', 'stylist'])->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status_reservasi', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_reservasi', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        $reservasiTerbaru = $query->take(10)->get();

        return view('admin.dashboard', compact(
            'totalReservasi',
            'pendapatan',
            'menungguVerifikasi',
            'pelangganBaru',
            'reservasiTerbaru'
        ));
    }

    public function addon(Request $request)
    {
        $query = DB::table('addon');
        if ($request->filled('search')) {
            $query->where('nama_addon', 'like', '%' . $request->search . '%');
        }
        $addons = $query->orderByDesc('id_addon')->paginate(10)->withQueryString();
        return view('admin.addon.index', compact('addons'));
    }

    public function storeAddon(Request $request)
    {
        $request->validate([
            'nama_addon' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'durasi_tambahan' => 'required|integer|min:1',
        ]);

        DB::table('addon')->insert([
            'nama_addon' => $request->nama_addon,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'durasi_tambahan' => $request->durasi_tambahan,
            'status' => 'aktif',
        ]);

        return back()->with('success', 'Add-on berhasil ditambahkan.');
    }

    public function destroyAddon($id)
    {
        DB::table('addon')->where('id_addon', $id)->delete();
        return back()->with('success', 'Add-on berhasil dihapus.');
    }

    public function stylist(Request $request)
    {
        $query = DB::table('stylist');
        if ($request->filled('search')) {
            $query->where('nama_stylist', 'like', '%' . $request->search . '%')
                  ->orWhere('spesialisasi', 'like', '%' . $request->search . '%');
        }
        $stylists = $query->orderByDesc('id_stylist')->paginate(10)->withQueryString();
        return view('admin.stylist.index', compact('stylists'));
    }

    public function storeStylist(Request $request)
    {
        $request->validate([
            'nama_stylist' => 'required|string|max:100',
            'spesialisasi' => 'required|string|max:100',
        ]);

        DB::table('stylist')->insert([
            'nama_stylist' => $request->nama_stylist,
            'spesialisasi' => $request->spesialisasi,
            'no_hp' => $request->no_hp,
            'email' => $request->email,
            'status_kerja' => 'aktif',
        ]);

        return back()->with('success', 'Data stylist berhasil ditambahkan.');
    }

    public function destroyStylist($id)
    {
        DB::table('stylist')->where('id_stylist', $id)->delete();
        return back()->with('success', 'Data stylist berhasil dihapus.');
    }

    public function ulasan()
    {
        $userKey = Schema::hasColumn('users', 'id_user') ? 'users.id_user' : 'users.id';

        $ulasans = DB::table('ulasan')
            ->leftJoin('users', 'ulasan.id_user', '=', $userKey)
            ->leftJoin('reservasi', 'ulasan.id_reservasi', '=', 'reservasi.id_reservasi')
            ->select('ulasan.*', 'users.name as nama_pelanggan', 'reservasi.kode_reservasi')
            ->orderByDesc('ulasan.id_ulasan')
            ->paginate(10);

        return view('admin.ulasan.index', compact('ulasans'));
    }

    public function laporan()
    {
        $userKey = Schema::hasColumn('users', 'id_user') ? 'users.id_user' : 'users.id';

        $totalTransaksi = DB::table('reservasi')->count();
        $totalOmzet = Schema::hasTable('pembayaran')
            ? DB::table('pembayaran')->where('status_pembayaran', 'Lunas')->sum('total_bayar')
            : 0;

        $transaksi = DB::table('reservasi')
            ->leftJoin('users', 'reservasi.id_user', '=', $userKey)
            ->leftJoin('layanan', 'reservasi.id_layanan', '=', 'layanan.id_layanan')
            ->select('reservasi.*', 'users.name as nama_pelanggan', 'layanan.nama_layanan')
            ->orderByDesc('reservasi.tanggal_reservasi')
            ->paginate(10);

        return view('admin.laporan.index', compact('totalTransaksi', 'totalOmzet', 'transaksi'));
    }
}