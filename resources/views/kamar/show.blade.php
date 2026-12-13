@extends('layouts.admin')
@section('title', 'Detail Kamar')

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            @if ($kamar->gambar_url)
                <img src="{{ $kamar->gambar_url }}" class="foto-detail" alt="{{ $kamar->tipe_kamar }}">
            @else
                <div class="foto-detail-ph"><i class="bi bi-image"></i></div>
            @endif

            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                    <div>
                        <div class="text-muted small">{{ $kamar->kode }}</div>
                        <h4 class="fw-bold mb-0">{{ $kamar->tipe_kamar }}</h4>
                    </div>
                    <span class="badge text-bg-{{ $kamar->warna_status }} fs-6">{{ $kamar->status }}</span>
                </div>

                <dl class="daftar-info row mb-0">
                    <dt class="col-sm-4">Harga per Malam</dt>
                    <dd class="col-sm-8">{{ $kamar->harga_rupiah }}</dd>

                    <dt class="col-sm-4">Kapasitas</dt>
                    <dd class="col-sm-8">{{ $kamar->kapasitas_orang }} orang</dd>

                    <dt class="col-sm-4">Fasilitas</dt>
                    <dd class="col-sm-8">
                        @foreach ($kamar->fasilitas_list as $f)
                            <span class="badge text-bg-light border">{{ $f }}</span>
                        @endforeach
                    </dd>

                    <dt class="col-sm-4">Deskripsi</dt>
                    <dd class="col-sm-8">{{ $kamar->deskripsi ?: '-' }}</dd>

                    <dt class="col-sm-4">Dibuat</dt>
                    <dd class="col-sm-8">{{ $kamar->created_at?->format('d-m-Y H:i') }}</dd>

                    <dt class="col-sm-4">Terakhir diubah</dt>
                    <dd class="col-sm-8 mb-0">{{ $kamar->updated_at?->format('d-m-Y H:i') }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="fw-bold">Ubah Status</h6>
                <form action="{{ route('kamar.status', $kamar) }}" method="POST" class="d-flex gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="form-select @error('status') is-invalid @enderror">
                        @foreach (\App\Models\KamarHotel::STATUS as $s)
                            <option value="{{ $s }}" @selected($kamar->status === $s)>{{ $s }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary">Simpan</button>
                </form>
                @error('status') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="card">
            <div class="card-body d-grid gap-2">
                <a href="{{ route('kamar.edit', $kamar) }}" class="btn btn-success"><i class="bi bi-pencil-square"></i> Edit Data</a>
                <a href="{{ route('kamar.pdf.detail', $kamar) }}" target="_blank" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> Cetak PDF</a>
                <a href="{{ route('kamar.detail', $kamar) }}" target="_blank" class="btn btn-outline-secondary"><i class="bi bi-globe"></i> Lihat di Website</a>
                <form action="{{ route('kamar.destroy', $kamar) }}" method="POST" class="d-grid"
                      data-konfirmasi="Yakin ingin menghapus data {{ $kamar->tipe_kamar }}?">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
                </form>
                <a href="{{ route('kamar.index') }}" class="btn btn-light">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
