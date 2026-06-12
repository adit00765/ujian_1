<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AlatOutdoor;
use App\Models\KategoriAlat;

class AlatOutdoorController extends Controller
{
    // Menampilkan semua data alat outdoor beserta kategorinya
    public function index()
    {
        $alats = AlatOutdoor::with('kategori')->get();
        return view('alat.index', compact('alats'));
    }

    // Menampilkan halaman form tambah alat
    public function create()
    {
        $kategoris = KategoriAlat::all();
        return view('alat.create', compact('kategoris'));
    }

    // Memproses penyimpanan data alat baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori_alats,id',
            'nama_alat'   => 'required|string|max:255',
            'stok'        => 'required|integer|min:0',
            'harga_sewa'  => 'required|numeric|min:0',
        ]);

        AlatOutdoor::create([
            'kategori_id' => $request->kategori_id,
            'nama_alat'   => $request->nama_alat,
            'stok'        => $request->stok,
            'harga_sewa'  => $request->harga_sewa,
        ]);

        return redirect()->route('alat.index')->with('success', 'Alat outdoor baru berhasil ditambahkan!');
    }

    // Menampilkan halaman form edit data alat
    public function edit($id)
    {
        $alat = AlatOutdoor::findOrFail($id);
        $kategoris = KategoriAlat::all();
        return view('alat.edit', compact('alat', 'kategoris'));
    }

    // Memproses pembaruan data alat
    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori_alats,id',
            'nama_alat'   => 'required|string|max:255',
            'stok'        => 'required|integer|min:0',
            'harga_sewa'  => 'required|numeric|min:0',
        ]);

        $alat = AlatOutdoor::findOrFail($id);
        $alat->update($request->all());

        return redirect()->route('alat.index')->with('success', 'Data alat outdoor berhasil diperbarui!');
    }

    // Menghapus data alat dari database
    public function destroy($id)
    {
        $alat = AlatOutdoor::findOrFail($id);
        $alat->delete();

        return redirect()->route('alat.index')->with('success', 'Alat outdoor berhasil dihapus!');
    }
}