<?php

namespace App\Http\Controllers;

use App\Models\KamarHotel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KamarHotelController extends Controller
{
    private function rules(): array
    {
        return [
            'tipe_kamar'      => ['required', 'string', 'max:100'],
            'deskripsi'       => ['nullable', 'string', 'max:2000'],
            'harga_per_malam' => ['required', 'integer', 'min:0', 'max:100000000'],
            'fasilitas'       => ['required', 'string', 'max:500'],
            'status'          => ['required', 'in:Tersedia,Terisi,Perawatan'],
            'kapasitas_orang' => ['required', 'integer', 'min:1', 'max:20'],
            'gambar'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'required'   => ':attribute wajib diisi.',
            'string'     => ':attribute harus berupa teks.',
            'integer'    => ':attribute harus berupa angka bulat.',
            'min'        => ':attribute minimal :min.',
            'max'        => ':attribute maksimal :max.',
            'in'         => ':attribute tidak valid.',
            'image'      => ':attribute harus berupa gambar.',
            'mimes'      => ':attribute harus berformat jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    private function attributes(): array
    {
        return [
            'tipe_kamar'      => 'Tipe kamar',
            'deskripsi'       => 'Deskripsi',
            'harga_per_malam' => 'Harga per malam',
            'fasilitas'       => 'Fasilitas',
            'status'          => 'Status',
            'kapasitas_orang' => 'Kapasitas orang',
            'gambar'          => 'Gambar',
        ];
    }

    // READ - daftar (DataTables)
    public function index()
    {
        $kamars = KamarHotel::orderBy('id_hotel')->get();

        return view('kamar.index', compact('kamars'));
    }

    // CREATE - form
    public function create()
    {
        return view('kamar.create');
    }

    // CREATE - simpan
    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages(), $this->attributes());

        if ($request->hasFile('gambar')) {
            $data['gambar'] = KamarHotel::simpanGambar($request->file('gambar'));
        } else {
            unset($data['gambar']);
        }

        KamarHotel::create($data);

        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil ditambahkan.');
    }

    // READ - detail satu kamar (di halaman admin)
    public function show(KamarHotel $kamar)
    {
        return view('kamar.show', compact('kamar'));
    }

    // UPDATE - form
    public function edit(KamarHotel $kamar)
    {
        return view('kamar.edit', compact('kamar'));
    }

    // UPDATE - simpan
    public function update(Request $request, KamarHotel $kamar)
    {
        $data = $request->validate($this->rules(), $this->messages(), $this->attributes());

        if ($request->hasFile('gambar')) {
            $kamar->hapusGambar();
            $data['gambar'] = KamarHotel::simpanGambar($request->file('gambar'));
        } else {
            unset($data['gambar']);   // gambar lama dipertahankan
        }

        $kamar->update($data);

        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil diperbarui.');
    }

    // UPDATE - ubah status saja (dari halaman detail)
    public function updateStatus(Request $request, KamarHotel $kamar)
    {
        $data = $request->validate([
            'status' => ['required', 'in:Tersedia,Terisi,Perawatan'],
        ], [
            'required' => 'Status wajib dipilih.',
            'in'       => 'Status tidak valid.',
        ]);

        $kamar->update($data);

        return redirect()->route('kamar.show', $kamar)->with('success', 'Status kamar berhasil diubah menjadi ' . $data['status'] . '.');
    }

    // DELETE
    public function destroy(KamarHotel $kamar)
    {
        $kamar->hapusGambar();
        $kamar->delete();

        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil dihapus.');
    }

    // Report PDF: seluruh data kamar
    public function exportPdf()
    {
        $kamars = KamarHotel::orderBy('id_hotel')->get();

        $pdf = Pdf::loadView('kamar.pdf', compact('kamars'))
            ->setPaper('a4', 'landscape')
            ->setOptions([
                'chroot'          => public_path(),
                'isRemoteEnabled' => true,
            ]);

        return $pdf->stream('laporan-data-kamar-hotel.pdf');
    }

    // Report PDF: detail satu kamar
    public function exportPdfById(KamarHotel $kamar)
    {
        $pdf = Pdf::loadView('kamar.pdf-detail', compact('kamar'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'chroot'          => public_path(),
                'isRemoteEnabled' => true,
            ]);

        return $pdf->stream('detail-kamar-' . $kamar->kode . '.pdf');
    }
}