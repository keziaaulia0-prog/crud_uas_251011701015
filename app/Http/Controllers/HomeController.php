<?php

namespace App\Http\Controllers;

use App\Models\KamarHotel;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Halaman depan: hero + beberapa kamar unggulan + ringkasan
    public function index()
    {
        $unggulan = KamarHotel::where('status', 'Tersedia')
            ->orderBy('harga_per_malam')
            ->take(3)
            ->get();

        $ringkasan = [
            'total'      => KamarHotel::count(),
            'tersedia'   => KamarHotel::where('status', 'Tersedia')->count(),
            'harga_mulai' => KamarHotel::min('harga_per_malam'),
        ];

        return view('home', compact('unggulan', 'ringkasan'));
    }

    // Halaman Kamar: semua kamar + pencarian dan filter
    public function kamar(Request $request)
    {
        $query = KamarHotel::query();

        if ($cari = trim((string) $request->query('q'))) {
            $query->where('tipe_kamar', 'like', "%{$cari}%");
        }

        if (in_array($request->query('status'), KamarHotel::STATUS, true)) {
            $query->where('status', $request->query('status'));
        }

        if ($kapasitas = (int) $request->query('kapasitas')) {
            $query->where('kapasitas_orang', '>=', $kapasitas);
        }

        match ($request->query('urut')) {
            'mahal' => $query->orderByDesc('harga_per_malam'),
            default => $query->orderBy('harga_per_malam'),
        };

        $kamars = $query->paginate(9)->withQueryString();

        return view('publik.kamar', compact('kamars'));
    }

    // detail satu kamar
    public function show(KamarHotel $kamar)
    {
        $lainnya = KamarHotel::where('id_hotel', '!=', $kamar->id_hotel)
            ->orderBy('harga_per_malam')
            ->take(3)
            ->get();

        return view('publik.detail', compact('kamar', 'lainnya'));
    }

    // Halaman Fasilitas
    public function fasilitas()
    {
        $peta = [];

        foreach (KamarHotel::orderBy('harga_per_malam')->get() as $kamar) {
            foreach ($kamar->fasilitas_list as $nama) {
                $kunci = mb_strtolower($nama);
                $peta[$kunci]['nama'] ??= $nama;
                $peta[$kunci]['kamars'][] = $kamar;
            }
        }

        // yang tersedia di paling banyak kamar tampil lebih dulu
        uasort($peta, fn ($a, $b) => count($b['kamars']) <=> count($a['kamars']));

        return view('publik.fasilitas', ['fasilitas' => $peta]);
    }

    public function kontak()
    {
        return view('publik.kontak');
    }
}