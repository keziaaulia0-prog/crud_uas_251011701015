@php $status = old('status', $kamar->status ?? 'Tersedia'); @endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Tipe Kamar <span class="text-danger">*</span></label>
        <input type="text" name="tipe_kamar" value="{{ old('tipe_kamar', $kamar->tipe_kamar ?? '') }}"
               class="form-control @error('tipe_kamar') is-invalid @enderror" placeholder="Contoh: Deluxe Room">
        @error('tipe_kamar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Harga per Malam (Rp) <span class="text-danger">*</span></label>
        <input type="number" name="harga_per_malam" value="{{ old('harga_per_malam', $kamar->harga_per_malam ?? '') }}"
               class="form-control @error('harga_per_malam') is-invalid @enderror" min="0" placeholder="500000">
        @error('harga_per_malam') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Deskripsi <small class="text-muted">(opsional, tampil di halaman detail)</small></label>
        <textarea name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror"
                  placeholder="Jelaskan keunggulan kamar ini...">{{ old('deskripsi', $kamar->deskripsi ?? '') }}</textarea>
        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Fasilitas <span class="text-danger">*</span> <small class="text-muted">(pisahkan dengan koma)</small></label>
        <textarea name="fasilitas" rows="3" class="form-control @error('fasilitas') is-invalid @enderror"
                  placeholder="AC, TV, WiFi, Sarapan">{{ old('fasilitas', $kamar->fasilitas ?? '') }}</textarea>
        @error('fasilitas') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (\App\Models\KamarHotel::STATUS as $s)
                <option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Kapasitas Orang <span class="text-danger">*</span></label>
        <input type="number" name="kapasitas_orang" value="{{ old('kapasitas_orang', $kamar->kapasitas_orang ?? '') }}"
               class="form-control @error('kapasitas_orang') is-invalid @enderror" min="1" max="20">
        @error('kapasitas_orang') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Gambar <small class="text-muted">(jpg/png/webp, maks 2 MB{{ isset($kamar) ? '; kosongkan jika tidak ingin mengganti' : '' }})</small></label>
        <input type="file" name="gambar" accept="image/*" id="inputGambar"
               class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror

        <div class="mt-2">
            @if (isset($kamar) && $kamar->gambar_url)
                <img id="preview" src="{{ $kamar->gambar_url }}" class="rounded" alt="Gambar saat ini">
            @else
                <img id="preview" class="rounded d-none" alt="Pratinjau gambar">
            @endif
        </div>
    </div>
</div>

<div class="mt-4">
    <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
    <a href="{{ route('kamar.index') }}" class="btn btn-secondary">Batal</a>
</div>
