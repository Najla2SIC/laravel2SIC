<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with(['reservasi.user', 'reservasi.layanan'])->latest()->paginate(10);
        return view('admin.verifikasi.index', compact('pembayaran'));
    }

    public function updateStatus(Request $request, $id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->update([
            'status_pembayaran' => $request->status_pembayaran,
            'alasan_penolakan' => $request->alasan_penolakan,
        ]);

        if ($request->status_pembayaran === 'Lunas') {
            Reservasi::where('id_reservasi', $pembayaran->id_reservasi)
                ->update(['status_reservasi' => 'Dikonfirmasi']);
        }

        return back()->with('success', 'Status pembayaran berhasil diperbarui!');
    }
}
