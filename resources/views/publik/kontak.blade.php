@extends('layouts.public')

@section('title', 'Kontak')
@section('judul', 'Hubungi Kami')
@section('banner', 'banner-kontak')
@section('crumb', 'Kontak')

@section('content')
<section class="py-5">
    <div class="container">
        <h2 class="judul text-center mb-1">Informasi & Reservasi</h2>
        <p class="text-center text-muted mb-5">Tim kami siap membantu reservasi dan pertanyaan Anda.</p>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="kontak-card">
                    <i class="bi bi-geo-alt"></i>
                    <h6 class="serif fw-bold mt-3">Alamat</h6>
                    <p class="text-muted small mb-0">{{ config('hotel.alamat') }}</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="kontak-card">
                    <i class="bi bi-telephone"></i>
                    <h6 class="serif fw-bold mt-3">Telepon</h6>
                    <p class="text-muted small mb-0">{{ config('hotel.telepon') }}</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="kontak-card">
                    <i class="bi bi-envelope"></i>
                    <h6 class="serif fw-bold mt-3">Email</h6>
                    <p class="text-muted small mb-0">{{ config('hotel.email') }}</p>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-1 justify-content-center">
            <div class="col-md-6">
                <div class="kontak-card">
                    <i class="bi bi-clock"></i>
                    <h6 class="serif fw-bold mt-3">Jam Menginap</h6>
                    <p class="text-muted small mb-0">Check-in mulai {{ config('hotel.check_in') }} &bull; Check-out sebelum {{ config('hotel.check_out') }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="kontak-card">
                    <i class="bi bi-whatsapp"></i>
                    <h6 class="serif fw-bold mt-3">Reservasi via WhatsApp</h6>
                    <a href="https://wa.me/{{ config('hotel.whatsapp') }}" target="_blank" rel="noopener" class="btn btn-book mt-2">CHAT SEKARANG</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
