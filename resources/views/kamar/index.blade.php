@extends('layouts.admin')
@section('title', 'Data Kamar Hotel')

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="fw-bold mb-3">Data Kamar Hotel</h5>
        <div class="mb-3 d-flex gap-2 flex-wrap">
            <a href="{{ route('kamar.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Add Data</a>
            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalPdf">
                <i class="bi bi-file-earmark-pdf"></i> Export PDF
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle w-100 datatable" data-nonorder="2,8">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Hotel</th>
                        <th>Gambar</th>
                        <th>Tipe Kamar</th>
                        <th>Harga per Malam</th>
                        <th>Fasilitas</th>
                        <th>Status</th>
                        <th>Kapasitas</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kamars as $k)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $k->kode }}</td>
                            <td>
                                @if ($k->gambar_url)
                                    <img src="{{ $k->gambar_url }}" class="thumb" alt="{{ $k->tipe_kamar }}">
                                @else
                                    <div class="thumb-ph"><i class="bi bi-image"></i></div>
                                @endif
                            </td>
                            <td>{{ $k->tipe_kamar }}</td>
                            <td data-order="{{ $k->harga_per_malam }}">{{ $k->harga_rupiah }}</td>
                            <td>{{ $k->fasilitas }}</td>
                            <td><span class="badge text-bg-{{ $k->warna_status }}">{{ $k->status }}</span></td>
                            <td>{{ $k->kapasitas_orang }} orang</td>
                            <td class="text-nowrap">
                                <a href="{{ route('kamar.show', $k) }}" class="btn btn-info btn-sm text-white">Detail</a>
                                <a href="{{ route('kamar.edit', $k) }}" class="btn btn-success btn-sm">Edit</a>
                                <form action="{{ route('kamar.destroy', $k) }}" method="POST" class="d-inline"
                                      data-konfirmasi="Yakin ingin menghapus data {{ $k->tipe_kamar }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal preview PDF --}}
<div class="modal fade" id="modalPdf" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-file-earmark-pdf text-danger"></i> Preview Laporan Data Kamar Hotel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <iframe id="framePdf" src="about:blank" style="width:100%;height:75vh;border:0"></iframe>
            </div>
            <div class="modal-footer">
                <small class="text-muted me-auto">Untuk mengunduh, gunakan tombol download pada pratinjau PDF.</small>
                <a href="{{ route('kamar.pdf') }}" target="_blank" class="btn btn-danger"><i class="bi bi-box-arrow-up-right"></i> Buka di Tab Baru</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Pratinjau PDF dimuat saat modal dibuka, dikosongkan lagi saat ditutup
    var modalPdf = document.getElementById('modalPdf');
    modalPdf.addEventListener('show.bs.modal', function () {
        document.getElementById('framePdf').src = "{{ route('kamar.pdf') }}";
    });
    modalPdf.addEventListener('hidden.bs.modal', function () {
        document.getElementById('framePdf').src = 'about:blank';
    });
</script>
@endpush
