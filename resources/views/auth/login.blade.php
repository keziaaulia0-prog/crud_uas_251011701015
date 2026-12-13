<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - {{ config('hotel.nama') }}</title>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/site.css') }}" rel="stylesheet">
</head>
<body>
<div class="login-page">
    <div class="card login-card p-4 m-3">
        <div class="text-center mb-3">
            <i class="bi bi-building fs-1 text-primary"></i>
            <h4 class="fw-bold mb-0">{{ config('hotel.nama') }}</h4>
            <small class="text-muted">Login Administrator</small>
        </div>

        <form action="{{ route('login.process') }}" method="POST" novalidate>
            @csrf
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" value="{{ old('username') }}"
                       class="form-control @error('username') is-invalid @enderror" autofocus autocomplete="username">
                @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="current-password">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button class="btn btn-primary w-100">Login</button>
        </form>

        <div class="text-center mt-3 small">
            <a href="{{ route('home') }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke website</a>
        </div>
        <div class="text-center text-muted small mt-2">Rekayasa Web | SI UNPAM</div>
    </div>
</div>
</body>
</html>
