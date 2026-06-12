<?php

namespace App\Http\Controllers;

use App\Models\Penyewaan;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalian = Pengembalian::with('penyewaan.alatOutdoor', 'penyewaan.user')->get();
        return view('pengembalian.index', compact('pengembalian'));
    }

    public function create()
    {
        $penyewaan = Penyewaan::with(['alatOutdoor', 'user'])
            ->whereDoesntHave('pengembalian')
            ->get();

        return view('pengembalian.create', compact('penyewaan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penyewaan_id' => 'required|exists:penyewaans,id',
            'tanggal_dikembalikan' => 'required|date',
            'status_kondisi' => 'required',
            'denda' => 'required|numeric|min:0',
        ]);

        Pengembalian::create([
            'penyewaan_id' => $request->penyewaan_id,
            'tanggal_kembali' => $request->tanggal_dikembalikan,
            'kondisi' => $request->status_kondisi,
            'denda' => $request->denda,
        ]);

        return redirect()->route('pengembalian.index')->with('success', 'Barang berhasil dikembalikan!');
    }

    public function edit($id)
    {
        $pengembalian = Pengembalian::findOrFail($id);
        $penyewaan = Penyewaan::with(['alatOutdoor', 'user'])->get();

        return view('pengembalian.edit', compact('pengembalian', 'penyewaan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'penyewaan_id' => 'required|exists:penyewaans,id',
            'tanggal_dikembalikan' => 'required|date',
            'status_kondisi' => 'required',
            'denda' => 'required|numeric|min:0',
        ]);

        $pengembalian = Pengembalian::findOrFail($id);
        $pengembalian->update([
            'penyewaan_id' => $request->penyewaan_id,
            'tanggal_kembali' => $request->tanggal_dikembalikan,
            'kondisi' => $request->status_kondisi,
            'denda' => $request->denda,
        ]);

        return redirect()->route('pengembalian.index')->with('success', 'Data pengembalian berhasil diubah!');
    }

    public function destroy($id)
    {
        Pengembalian::destroy($id);
        return redirect()->route('pengembalian.index')->with('success', 'Data berhasil dihapus!');
    }
}
