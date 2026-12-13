@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    @php
        $kartu = [
            ['Total Kamar', $total, 'bi-building', 'primary'],
            ['Tersedia', $tersedia, 'bi-check-circle', 'success'],
            ['Terisi', $terisi, 'bi-person-fill', 'danger'],
            ['Perawatan', $perawatan, 'bi-tools', 'warning'],
        ];
    @endphp
    @foreach ($kartu as [$label, $jumlah, $ikon, $warna])
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">{{ $label }}</div>
                        <div class="fs-2 fw-bold">{{ $jumlah }}</div>
                    </div>
                    <i class="bi {{ $ikon }} fs-1 text-{{ $warna }}"></i>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="fw-bold">Selamat datang, {{ auth()->user()->name }}!</h5>
                <p class="text-muted">Kelola data kamar hotel melalui tombol di bawah.</p>
                <div class="text-muted small">Rata-rata harga per malam</div>
                <div class="fs-4 fw-bold mb-3">Rp {{ number_format($rataHarga, 0, ',', '.') }}</div>
                <a href="{{ route('kamar.index') }}" class="btn btn-primary"><i class="bi bi-door-open"></i> Kelola Data Kamar</a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Kamar Terbaru</h5>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr><th>ID Hotel</th><th>Tipe Kamar</th><th>Harga</th><th>Status</th><th></th></tr>
                        </thead>
                        <tbody>
                            @forelse ($terbaru as $k)
                                <tr>
                                    <td>{{ $k->kode }}</td>
                                    <td>{{ $k->tipe_kamar }}</td>
                                    <td>{{ $k->harga_rupiah }}</td>
                                    <td><span class="badge text-bg-{{ $k->warna_status }}">{{ $k->status }}</span></td>
                                    <td class="text-end"><a href="{{ route('kamar.show', $k) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">Belum ada data kamar.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
