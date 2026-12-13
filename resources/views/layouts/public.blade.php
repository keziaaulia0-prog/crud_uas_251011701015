<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') - {{ config('hotel.nama') }}</title>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/site.css') }}" rel="stylesheet">
</head>
<body>

{{-- ===== Top bar ===== --}}
<div class="topbar">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-4"><i class="bi bi-envelope"></i> <span class="d-none d-md-inline">{{ config('hotel.email') }}</span></div>
            <div class="col-4 logo">
                <a href="{{ route('home') }}"><span class="huruf">G</span><small>{{ strtoupper(config('hotel.nama')) }}</small></a>
            </div>
            <div class="col-4 text-end"><span class="d-none d-md-inline">{{ config('hotel.telepon') }}</span> <i class="bi bi-telephone-fill"></i></div>
        </div>
    </div>
</div>

{{-- ===== Menu: tiap menu membuka halaman sendiri ===== --}}
<nav class="menu-bar navbar navbar-expand-md p-0">
    <div class="container-fluid p-0">
        <button class="navbar-toggler text-white border-0 ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <i class="bi bi-list text-white fs-4"></i>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">HOME</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('kamar.daftar', 'kamar.detail') ? 'active' : '' }}" href="{{ route('kamar.daftar') }}">KAMAR</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('fasilitas') ? 'active' : '' }}" href="{{ route('fasilitas') }}">FASILITAS</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">KONTAK</a></li>
                <li class="nav-item">
                    @auth
                        <a class="nav-link" href="{{ route('dashboard') }}">DASHBOARD</a>
                    @else
                        <a class="nav-link" href="{{ route('login') }}">LOGIN</a>
                    @endauth
                </li>
            </ul>
            <a href="{{ route('kamar.daftar') }}" class="btn btn-cari d-flex align-items-center justify-content-center"><i class="bi bi-search"></i></a>
        </div>
    </div>
</nav>

{{-- ===== Hero (khusus halaman depan) atau banner judul halaman ===== --}}
@hasSection('hero')
    @yield('hero')
@else
    <header class="page-banner @yield('banner')">
        <div class="container">
            <h1>@yield('judul')</h1>
            <div class="crumb"><a href="{{ route('home') }}">Home</a> <span>/</span> @yield('crumb')</div>
        </div>
    </header>
@endif

<main>
    @yield('content')
</main>

<footer class="footer-hotel py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <h6>{{ config('hotel.nama') }}</h6>
                <p class="small mb-0">{{ config('hotel.tagline') }}. Kenyamanan kelas atas dengan harga bersahabat untuk liburan maupun perjalanan bisnis Anda.</p>
            </div>
            <div class="col-md-3">
                <h6>Menu</h6>
                <ul class="list-unstyled small mb-0">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('kamar.daftar') }}">Kamar</a></li>
                    <li><a href="{{ route('fasilitas') }}">Fasilitas</a></li>
                    <li><a href="{{ route('kontak') }}">Kontak</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6>Kontak</h6>
                <p class="small mb-1"><i class="bi bi-geo-alt"></i> {{ config('hotel.alamat') }}</p>
                <p class="small mb-1"><i class="bi bi-telephone"></i> {{ config('hotel.telepon') }}</p>
                <p class="small mb-0"><i class="bi bi-envelope"></i> {{ config('hotel.email') }}</p>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <div class="text-center small">&copy; {{ date('Y') }} {{ config('hotel.nama') }} - Tugas UAS Rekayasa Web</div>
    </div>
</footer>

<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/site.js') }}"></script>
@stack('scripts')
</body>
</html>