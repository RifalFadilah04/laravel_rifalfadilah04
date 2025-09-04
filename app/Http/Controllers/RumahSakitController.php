<?php

namespace App\Http\Controllers;

use App\Models\RumahSakit;
use Illuminate\Http\Request;

class RumahSakitController extends Controller
{
    /**
     * Tampilkan daftar sumber daya.
     */
    public function index()
    {
        $rumahsakit = RumahSakit::all();
        return view('rumahsakit.index', compact('rumahsakit'));
    }

    /**
     * Tampilkan formulir untuk membuat sumber daya baru.
     */
    public function create()
    {
        return view('rumahsakit.create');
    }

    /**
     * Simpan sumber daya yang baru dibuat di penyimpanan.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_rumah_sakit' => 'required|string|max:255',
            'alamat'           => 'required|string',
            'email'            => 'required|email|unique:rumah_sakits,email',
            'telepon'          => 'required|string|max:15',
        ]);

        RumahSakit::create($request->all());

 
        return redirect()->route('rumahsakit.index')->with('success', 'Data Rumah Sakit berhasil ditambahkan.');
    }

    /**
     * Tampilkan sumber daya yang ditentukan.
     */
    public function show(RumahSakit $rumahsakit)
    {
        return view('rumahsakit.show', compact('rumahsakit'));
    }

    /**
     * Tampilkan formulir untuk mengedit sumber daya yang ditentukan.
     */
    public function edit(RumahSakit $rumahsakit)
    {
        return view('rumahsakit.edit', compact('rumahsakit'));
    }

    /**
     * Perbarui sumber daya yang ditentukan di penyimpanan.
     */
    public function update(Request $request, RumahSakit $rumahsakit)
    {
        $request->validate([
            'nama_rumah_sakit' => 'required|string|max:255',
            'alamat' => 'required|string',
            'email' => 'required|email|unique:rumah_sakits,email,' . $rumahsakit->id,
            'telepon' => 'required|string|max:15',
        ]);

        $rumahsakit->update($request->all());

        return redirect()->route('rumahsakit.index')->with('success', 'Data Rumah Sakit berhasil diperbarui.');
    }

    /**
     * Hapus sumber daya yang ditentukan dari penyimpanan.
     */
    public function destroy(RumahSakit $rumahsakit)
    {
        
        $rumahsakit->delete();

        return redirect()->route('rumahsakit.index')->with('success', 'Data Rumah Sakit berhasil dihapus.');
    }
}