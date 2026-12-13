<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

class KamarHotel extends Model
{
    public const STATUS = ['Tersedia', 'Terisi', 'Perawatan'];

    public const WARNA_STATUS = [
        'Tersedia'  => 'success',
        'Terisi'    => 'danger',
        'Perawatan' => 'warning',
    ];

    // Folder khusus untuk gambar hasil upload (gambar bawaan di images/kamar tidak ikut terhapus)
    private const FOLDER_UPLOAD = 'images/kamar/upload';

    protected $table = 'kamar_hotels';
    protected $primaryKey = 'id_hotel';

    protected $fillable = [
        'gambar',
        'tipe_kamar',
        'deskripsi',
        'harga_per_malam',
        'fasilitas',
        'status',
        'kapasitas_orang',
    ];

    public function getRouteKeyName(): string
    {
        return 'id_hotel';
    }

    // ---------- Accessor ----------

    public function getKodeAttribute(): string
    {
        return 'HTL-' . str_pad($this->id_hotel, 3, '0', STR_PAD_LEFT);
    }

    public function getWarnaStatusAttribute(): string
    {
        return self::WARNA_STATUS[$this->status] ?? 'secondary';
    }

    public function getHargaRupiahAttribute(): string
    {
        return 'Rp ' . number_format($this->harga_per_malam, 0, ',', '.');
    }

    // URL gambar, null kalau belum ada / file-nya sudah tidak ada
    public function getGambarUrlAttribute(): ?string
    {
        if ($this->gambar && is_file(public_path($this->gambar))) {
            return asset($this->gambar);
        }

        return null;
    }

    public function getFasilitasListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->fasilitas))));
    }

    // ---------- Gambar ----------

    public static function simpanGambar(UploadedFile $file): string
    {
        $nama = $file->hashName();
        $file->move(public_path(self::FOLDER_UPLOAD), $nama);

        return self::FOLDER_UPLOAD . '/' . $nama;
    }

    public function hapusGambar(): void
    {
        if (!$this->gambar || !str_starts_with($this->gambar, self::FOLDER_UPLOAD . '/') || str_contains($this->gambar, '..')) {
            return;
        }

        $file = public_path($this->gambar);

        if (is_file($file)) {
            @unlink($file);
        }
    }

    // ---------- Ikon fasilitas (untuk halaman Fasilitas) ----------

    public static function ikonFasilitas(string $nama): string
    {
        $peta = [
            'wifi'         => 'bi-wifi',
            'ac'           => 'bi-snow',
            'tv'           => 'bi-tv',
            'sarapan'      => 'bi-cup-hot',
            'bathtub'      => 'bi-droplet-half',
            'jacuzzi'      => 'bi-water',
            'minibar'      => 'bi-cup-straw',
            'dapur'        => 'bi-egg-fried',
            'butler'       => 'bi-person-badge',
            'sofa'         => 'bi-lamp',
            'ruang tamu'   => 'bi-door-open',
            'water heater' => 'bi-thermometer-sun',
            'kamar mandi'  => 'bi-badge-wc',
            'kasur'        => 'bi-moon-stars',
        ];

        foreach ($peta as $kata => $ikon) {
            if (preg_match('/\b' . preg_quote($kata, '/') . '\b/i', $nama)) {
                return $ikon;
            }
        }

        return 'bi-check2-circle';
    }
}