@extends('layouts.public')

@section('title', $kamar->tipe_kamar)
@section('judul', $kamar->tipe_kamar)
@section('banner', 'banner-kamar')
@section('crumb')
    <a href="{{ route('kamar.daftar') }}">Kamar</a> <span>/</span> {{ $kamar->tipe_kamar }}
@endsection

@section('content')
@php
    $tersedia = $kamar->status === 'Tersedia';
    $pesanWa  = rawurlencode("Halo {$kamar->tipe_kamar}, saya ingin memesan kamar {$kamar->tipe_kamar} ({$kamar->kode}). Apakah masih tersedia?");
@endphp
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                @if ($kamar->gambar_url)
                    <img src="{{ $kamar->gambar_url }}" class="foto-utama" alt="{{ $kamar->tipe_kamar }}">
                @else
                    <div class="foto-ph"><i class="bi bi-image"></i></div>
                @endif

                <div class="d-flex align-items-center flex-wrap gap-2 mt-4">
                    <h2 class="judul mb-0">{{ $kamar->tipe_kamar }}</h2>
                    <span class="badge text-bg-{{ $kamar->warna_status }}">{{ $kamar->status }}</span>
                </div>
                <div class="bintang my-2">★★★★★</div>
                <p class="text-muted">{{ $kamar->deskripsi ?: 'Kamar nyaman dengan fasilitas lengkap untuk menunjang kebutuhan Anda selama menginap.' }}</p>

                <div class="row g-3 my-3">
                    <div class="col-6 col-md-4">
                        <div class="kotak-info"><small class="text-muted">Kapasitas</small><div class="fw-bold"><i class="bi bi-people-fill"></i> {{ $kamar->kapasitas_orang }} orang</div></div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="kotak-info"><small class="text-muted">Check-in</small><div class="fw-bold"><i class="bi bi-box-arrow-in-right"></i> {{ config('hotel.check_in') }}</div></div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="kotak-info"><small class="text-muted">Check-out</small><div class="fw-bold"><i class="bi bi-box-arrow-right"></i> {{ config('hotel.check_out') }}</div></div>
                    </div>
                </div>

                <h5 class="judul fs-4 mt-4 mb-3">Fasilitas Kamar</h5>
                <div class="row g-3">
                    @foreach ($kamar->fasilitas_list as $f)
                        <div class="col-6 col-md-4">
                            <div class="kotak-info d-flex align-items-center gap-2">
                                <i class="bi {{ \App\Models\KamarHotel::ikonFasilitas($f) }} fs-5" style="color:var(--oren)"></i>
                                <span>{{ $f }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card card-pesan">
                    <div class="card-body p-4">
                        <div class="text-muted small">Harga per malam</div>
                        <div class="harga-besar mb-3">{{ $kamar->harga_rupiah }}</div>

                        @if ($tersedia)
                            <a href="https://wa.me/{{ config('hotel.whatsapp') }}?text={{ $pesanWa }}" target="_blank" rel="noopener" class="btn btn-book w-100 mb-2">
                                <i class="bi bi-whatsapp"></i> PESAN VIA WHATSAPP
                            </a>
                        @else
                            <button class="btn btn-secondary w-100 mb-2 rounded-0" disabled>
                                Kamar sedang {{ strtolower($kamar->status) }}
                            </button>
                        @endif
                        <a href="{{ route('kamar.daftar') }}" class="btn btn-outline-dark w-100 rounded-0">Lihat Kamar Lain</a>

                        <hr>
                        <div class="small text-muted">
                            <div><i class="bi bi-telephone"></i> {{ config('hotel.telepon') }}</div>
                            <div><i class="bi bi-envelope"></i> {{ config('hotel.email') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if ($lainnya->isNotEmpty())
            <h4 class="judul mt-5 mb-3">Kamar Lainnya</h4>
            <div class="row g-4">
                @foreach ($lainnya as $m)
                    <div class="col-sm-6 col-lg-4">
                        <a href="{{ route('kamar.detail', $m) }}" class="mini">
                            <div class="foto">
                                @if ($m->gambar_url)
                                    <img src="{{ $m->gambar_url }}" alt="{{ $m->tipe_kamar }}">
                                @endif
                                <span class="tag">{{ $m->harga_rupiah }}</span>
                            </div>
                            <div class="p-3">
                                <h6 class="serif fw-bold mb-1">{{ $m->tipe_kamar }}</h6>
                                <small class="text-muted"><i class="bi bi-people-fill"></i> {{ $m->kapasitas_orang }} orang</small>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection