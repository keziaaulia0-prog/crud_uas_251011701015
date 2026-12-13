@extends('layouts.public')

@section('title', 'Fasilitas')
@section('judul', 'Fasilitas Hotel')
@section('banner', 'banner-fasilitas')
@section('crumb', 'Fasilitas')

@section('content')
<section class="py-5">
    <div class="container">
        <h2 class="judul text-center mb-1">Fasilitas Kami</h2>
        <p class="text-center text-muted mb-5">Seluruh fasilitas yang tersedia di kamar kami. Klik tipe kamar untuk melihat detailnya.</p>

        <div class="row g-4">
            @forelse ($fasilitas as $f)
                <div class="col-md-6 col-lg-4">
                    <div class="fas-card">
                        <div class="ikon mb-3"><i class="bi {{ \App\Models\KamarHotel::ikonFasilitas($f['nama']) }}"></i></div>
                        <h5 class="serif fw-bold">{{ $f['nama'] }}</h5>
                        <p class="small text-muted mb-2">Tersedia di {{ count($f['kamars']) }} tipe kamar</p>
                        <div>
                            @foreach ($f['kamars'] as $k)
                                <a href="{{ route('kamar.detail', $k) }}" class="pil">{{ $k->tipe_kamar }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    <i class="bi bi-emoji-frown fs-1"></i>
                    <p class="mt-2">Belum ada data fasilitas.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection