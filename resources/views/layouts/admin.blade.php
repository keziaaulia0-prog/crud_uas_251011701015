<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - {{ config('hotel.nama') }}</title>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/datatables/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body>
<div class="d-flex">
    <aside class="sidebar p-3 d-flex flex-column">
        <a href="{{ route('home') }}" class="text-white text-decoration-none fs-5 fw-bold mb-4">
            <i class="bi bi-building"></i> {{ config('hotel.nama') }}
        </a>
        <ul class="nav flex-column">
            <li><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li><a class="nav-link {{ request()->routeIs('kamar.index', 'kamar.create', 'kamar.edit', 'kamar.show') ? 'active' : '' }}" href="{{ route('kamar.index') }}"><i class="bi bi-door-open me-2"></i>Data Kamar Hotel</a></li>
            <li><a class="nav-link" href="{{ route('home') }}" target="_blank"><i class="bi bi-globe me-2"></i>Lihat Website</a></li>
        </ul>
        <div class="mt-auto text-secondary small">Rekayasa Web | SI UNPAM</div>
    </aside>

    <main class="flex-grow-1">
        <nav class="navbar bg-white shadow-sm px-4">
            <span class="navbar-brand mb-0 h6">@yield('title', 'Admin')</span>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('kamar.index') }}" class="btn btn-sm btn-outline-secondary d-lg-none"><i class="bi bi-door-open"></i></a>
                <span class="text-muted"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Logout</button>
                </form>
            </div>
        </nav>

        <div class="p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>

        <footer class="text-center text-muted small pb-4">&copy; {{ date('Y') }} Prodi Sistem Informasi - Universitas Pamulang</footer>
    </main>
</div>

<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('js/admin.js') }}"></script>
@stack('scripts')
</body>
</html>
