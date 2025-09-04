<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RumahSakit;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    /**
     * Tampilkan daftar sumber daya.
     */
    public function index(Request $request)
    {
        // Jika ada permintaan AJAX untuk filter
        if ($request->ajax()) {
            $query = Pasien::query();
            if ($request->filled('rumahsakit')) {
                $query->where('rumah_sakit_id', $request->rumahsakit);
            }
            $pasiens = $query->with('rumahsakit')->get();
            return response()->json($pasiens);
        }

        // Tampilkan halaman normal jika tidak ada permintaan AJAX
        $pasiens = Pasien::with('rumahsakit')->get();
        $rumahsakit = RumahSakit::all();
        return view('pasien.index', compact('pasiens', 'rumahsakit'));
    }

    /**
     * Tampilkan formulir untuk membuat sumber daya baru.
     */
    public function create()
    {
        $rumahsakit = RumahSakit::all();
        return view('pasien.create', compact('rumahsakit'));
    }

    /**
     * Simpan sumber daya yang baru dibuat di penyimpanan.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telpon' => 'required|string|max:15',
            'rumah_sakit_id' => 'required|exists:rumah_sakits,id',
        ]);
        
        Pasien::create($request->all());

        return redirect()->route('pasien.index')->with('success', 'Data Pasien berhasil ditambahkan.');
    }

    /**
     * Tampilkan sumber daya yang ditentukan.
     */
    public function show(Pasien $pasien)
    {
        return view('pasien.show', compact('pasien'));
    }

    /**
     * Tampilkan formulir untuk mengedit sumber daya yang ditentukan.
     */
    public function edit(Pasien $pasien)
    {
        $rumahsakit = RumahSakit::all();
        return view('pasien.edit', compact('pasien', 'rumahsakit'));
    }

    /**
     * Perbarui sumber daya yang ditentukan di penyimpanan.
     */
    public function update(Request $request, Pasien $pasien)
    {
        $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telpon' => 'required|string|max:15',
            'rumah_sakit_id' => 'required|exists:rumah_sakits,id',
        ]);

        $pasien->update($request->all());

        return redirect()->route('pasien.index')->with('success', 'Data Pasien berhasil diperbarui.');
    }

    /**
     * Hapus sumber daya yang ditentukan dari penyimpanan.
     */
    public function destroy(Pasien $pasien)
    {
        $pasien->delete();

        return redirect()->route('pasien.index')->with('success', 'Data Pasien berhasil dihapus.');
    }
}