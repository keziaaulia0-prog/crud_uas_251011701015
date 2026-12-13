<div class="room">
    <div class="foto">
        @if ($k->gambar_url)
            <img src="{{ $k->gambar_url }}" alt="{{ $k->tipe_kamar }}">
        @else
            <div class="ph"><i class="bi bi-image"></i></div>
        @endif
        <span class="harga">{{ $k->harga_rupiah }}</span>
        <span class="status badge text-bg-{{ $k->warna_status }}">{{ $k->status }}</span>
    </div>
    <div class="px-3 pb-3">
        <h6>{{ $k->tipe_kamar }}</h6>
        <div class="bintang mb-2">★★★★★</div>
        <div class="d-flex justify-content-between align-items-center">
            <span class="info"><i class="bi bi-people-fill"></i> {{ $k->kapasitas_orang }} orang / malam</span>
            <a href="{{ route('kamar.detail', $k) }}" class="btn btn-more">LEARN MORE</a>
        </div>
    </div>
</div>
