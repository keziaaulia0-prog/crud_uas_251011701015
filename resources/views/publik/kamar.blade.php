@extends('layouts.public')

@section('title', 'Kamar')
@section('judul', 'Kamar Kami')
@section('banner', 'banner-kamar')
@section('crumb', 'Kamar')

@section('content')
<section class="py-5">
    <div class="container">

        <form method="GET" action="{{ route('kamar.daftar') }}" class="filter-box mb-4">
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small mb-1">Cari tipe kamar</label>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Contoh: Deluxe">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small mb-1">Status</label>
                    <select name="status" class="form-select filter-otomatis">
                        <option value="">Semua</option>
                        @foreach (\App\Models\KamarHotel::STATUS as $s)
                            <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small mb-1">Kapasitas min.</label>
                    <select name="kapasitas" class="form-select filter-otomatis">
                        <option value="">Semua</option>
                        @foreach ([1, 2, 3, 4, 5, 6] as $n)
                            <option value="{{ $n }}" @selected((int) request('kapasitas') === $n)>{{ $n }} orang</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small mb-1">Urutkan</label>
                    <select name="urut" class="form-select filter-otomatis">
                        <option value="murah" @selected(request('urut') !== 'mahal')>Harga terendah</option>
                        <option value="mahal" @selected(request('urut') === 'mahal')>Harga tertinggi</option>
                    </select>
                </div>
                <div class="col-6 col-md-2 d-flex gap-2">
                    <button class="btn btn-book flex-fill"><i class="bi bi-search"></i> Cari</button>
                    <a href="{{ route('kamar.daftar') }}" class="btn btn-outline-secondary rounded-0" title="Reset"><i class="bi bi-x-lg"></i></a>
                </div>
            </div>
        </form>

        <p class="text-muted small">Menampilkan {{ $kamars->total() }} kamar</p>

        <div class="row g-4">
            @forelse ($kamars as $k)
                <div class="col-sm-6 col-lg-4">
                    @include('partials.kartu-kamar')
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    <i class="bi bi-emoji-frown fs-1"></i>
                    <p class="mt-2">Tidak ada kamar yang sesuai dengan pencarian Anda.</p>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $kamars->links() }}
        </div>
    </div>
</section>
@endsection