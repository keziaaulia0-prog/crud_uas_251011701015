<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Kamar {{ $kamar->kode }}</title>
    <style>{!! file_get_contents(public_path('css/pdf.css')) !!}</style>
</head>
<body>
    <h2>DETAIL KAMAR HOTEL</h2>
    <div class="subtitle">{{ config('hotel.nama') }} &middot; Tanggal Cetak: {{ now()->format('d-m-Y') }}</div>

    <table class="detail-table">
        <tr>
            <th colspan="2" class="detail-header">{{ $kamar->tipe_kamar }} ({{ $kamar->kode }})</th>
        </tr>
        <tr>
            <td colspan="2" class="detail-image">
                @if ($kamar->gambar_url)
                    <img src="{{ public_path($kamar->gambar) }}" width="380" alt="">
                @else
                    Tidak ada gambar
                @endif
            </td>
        </tr>
        <tr><th class="label">ID Hotel</th><td>{{ $kamar->kode }}</td></tr>
        <tr><th class="label">Tipe Kamar</th><td>{{ $kamar->tipe_kamar }}</td></tr>
        <tr><th class="label">Harga per Malam</th><td>{{ $kamar->harga_rupiah }}</td></tr>
        <tr><th class="label">Fasilitas</th><td>{{ implode(', ', $kamar->fasilitas_list) }}</td></tr>
        <tr><th class="label">Status</th><td>{{ $kamar->status }}</td></tr>
        <tr><th class="label">Kapasitas Orang</th><td>{{ $kamar->kapasitas_orang }} orang</td></tr>
        <tr><th class="label">Deskripsi</th><td>{{ $kamar->deskripsi ?: '-' }}</td></tr>
    </table>
</body>
</html>
