<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Kamar Hotel</title>
    <style>{!! file_get_contents(public_path('css/pdf.css')) !!}</style>
</head>
<body>
    <h2>LAPORAN DATA KAMAR HOTEL</h2>
    <div class="subtitle">{{ config('hotel.nama') }} &middot; Tanggal Cetak: {{ now()->format('d-m-Y') }}</div>

    <table>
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
            </tr>
        </thead>
        <tbody>
            @forelse ($kamars as $k)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $k->kode }}</td>
                    <td>
                        @if ($k->gambar_url)
                            <img src="{{ public_path($k->gambar) }}" width="100" alt="">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $k->tipe_kamar }}</td>
                    <td>{{ $k->harga_rupiah }}</td>
                    <td>{{ $k->fasilitas }}</td>
                    <td>{{ $k->status }}</td>
                    <td>{{ $k->kapasitas_orang }} orang</td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align:center">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">Total data: {{ $kamars->count() }} kamar</div>
</body>
</html>
