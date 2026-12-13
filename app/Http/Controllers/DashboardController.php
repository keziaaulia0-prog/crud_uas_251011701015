<?php

namespace App\Http\Controllers;

use App\Models\KamarHotel;

class DashboardController extends Controller
{
    public function index()
    {
        $total     = KamarHotel::count();
        $tersedia  = KamarHotel::where('status', 'Tersedia')->count();
        $terisi    = KamarHotel::where('status', 'Terisi')->count();
        $perawatan = KamarHotel::where('status', 'Perawatan')->count();
        $rataHarga = (int) round(KamarHotel::avg('harga_per_malam') ?? 0);

        $terbaru = KamarHotel::orderByDesc('id_hotel')->take(5)->get();

        return view('dashboard', compact('total', 'tersedia', 'terisi', 'perawatan', 'rataHarga', 'terbaru'));
    }
}
