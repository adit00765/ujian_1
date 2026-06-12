<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategoriAlat;

class KategoriAlatController extends Controller
{
    /**
     * Menampilkan semua data kategori alat
     */
    public function index()
    {
        $kategoris = KategoriAlat::all();
        return view('kategori.index', compact('kategoris'));
    }

    /**
     * Menampilkan halaman form tambah kategori
     */
    public function create()
    {
        return view('kategori.create');
    }

    /**
     * Memproses penyimpanan data kategori baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
        ]);

        KategoriAlat::create([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()->route('kategori.index')->with('success', 'Kategori alat baru berhasil ditambahkan!');
    }

    /**
     * Menampilkan halaman form edit kategori
     */
    public function edit($id)
    {
        // Mencari data kategori berdasarkan ID yang mau di-edit
        $kategori = KategoriAlat::findOrFail($id);
        
        // Membuka form edit sambil mengirim data lamanya
        return view('kategori.edit', compact('kategori'));
    }

    /**
     * Memproses pembaruan data kategori ke database
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
        ]);

        $kategori = KategoriAlat::findOrFail($id);
        
        // Update nama kategori lama dengan data yang baru di-input
        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()->route('kategori.index')->with('success', 'Kategori alat berhasil diperbarui!');
    }

    /**
     * Menghapus data kategori dari database
     */
    public function destroy($id)
    {
        $kategori = KategoriAlat::findOrFail($id);
        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', 'Kategori alat berhasil dihapus!');
    }
}