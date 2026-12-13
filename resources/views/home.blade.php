@extends('layouts.public')

@section('title', config('hotel.tagline'))

@section('hero')
<div id="hero" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        @foreach ([
            ['s1 foto', 'Enjoy A Luxury Experience', 'Kenyamanan kelas atas dengan harga bersahabat'],
            ['s2 foto', 'Rest, Relax & Rejuvenate', 'Kamar nyaman untuk liburan keluarga Anda'],
            ['s3 foto', 'Your Home Away From Home', 'Fasilitas lengkap untuk perjalanan bisnis Anda'],
        ] as $i => [$kelas, $judul, $sub])
            <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                <div class="hero-slide {{ $kelas }}">
                    <div class="container">
                        <h1>{{ $judul }}</h1>
                        <p class="mb-4">{{ $sub }}</p>
                        <a href="{{ route('kamar.daftar') }}" class="btn btn-book">BOOK NOW</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#hero" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
    <button class="carousel-control-next" type="button" data-bs-target="#hero" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
</div>
@endsection

@section('content')
{{-- Ringkasan --}}
<section class="ringkasan py-4">
    <div class="container">
        <div class="row text-center g-3">
            <div class="col-4"><div class="angka">{{ $ringkasan['total'] }}</div><small>TIPE KAMAR</small></div>
            <div class="col-4"><div class="angka">{{ $ringkasan['tersedia'] }}</div><small>KAMAR TERSEDIA</small></div>
            <div class="col-4"><div class="angka">{{ $ringkasan['harga_mulai'] ? 'Rp ' . number_format($ringkasan['harga_mulai'], 0, ',', '.') : '-' }}</div><small>HARGA MULAI / MALAM</small></div>
        </div>
    </div>
</section>

{{-- Kamar unggulan --}}
<section class="py-5">
    <div class="container">
        <h2 class="judul text-center mb-1">Our Most Popular Rooms</h2>
        <p class="text-center text-muted mb-4">Pilihan kamar terbaik yang siap Anda tempati</p>

        <div class="row g-4 justify-content-center">
            @forelse ($unggulan as $k)
                <div class="col-sm-6 col-lg-4">
                    @include('partials.kartu-kamar')
                </div>
            @empty
                <p class="text-center text-muted">Belum ada data kamar.</p>
            @endforelse
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('kamar.daftar') }}" class="btn btn-book">LIHAT SEMUA KAMAR</a>
        </div>
    </div>
</section>

{{-- Cuplikan fasilitas --}}
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="judul text-center mb-4">Fasilitas Kami</h2>
        <div class="row text-center g-4 fitur">
            <div class="col-6 col-md-3"><i class="bi bi-wifi"></i><h6 class="mt-2">WiFi Cepat</h6></div>
            <div class="col-6 col-md-3"><i class="bi bi-cup-hot"></i><h6 class="mt-2">Sarapan</h6></div>
            <div class="col-6 col-md-3"><i class="bi bi-snow"></i><h6 class="mt-2">Full AC</h6></div>
            <div class="col-6 col-md-3"><i class="bi bi-shield-check"></i><h6 class="mt-2">Keamanan 24 Jam</h6></div>
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('fasilitas') }}" class="btn btn-outline-dark rounded-0">Lihat Semua Fasilitas</a>
        </div>
    </div>
</section>

{{-- Ajakan --}}
<section class="cta py-5">
    <div class="container text-center">
        <h2 class="judul text-white">Siap Menginap Bersama Kami?</h2>
        <p class="mb-4">Hubungi kami untuk reservasi dan informasi kamar terbaru.</p>
        <a href="{{ route('kontak') }}" class="btn btn-book">HUBUNGI KAMI</a>
    </div>
</section>
@endsection