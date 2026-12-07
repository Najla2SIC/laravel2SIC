<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Stylist;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function beranda()
    {
        $layanan = Layanan::with('kategori')->where('status', 'Aktif')->take(6)->get();
        $stylist = Stylist::all();
        return view('public.beranda', compact('layanan', 'stylist'));
    }
}
