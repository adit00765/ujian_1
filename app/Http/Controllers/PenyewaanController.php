<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penyewaan;
use App\Models\AlatOutdoor; 
use Carbon\Carbon;

class PenyewaanController extends Controller
{
       public function index()
    {
        $penyewaan = Penyewaan::with(['alatOutdoor', 'user', 'pengembalian'])->get();
        return view('penyewaan.index', compact('penyewaan'));
    }

    public function create()
    {
        $alats = AlatOutdoor::all();
        return view('penyewaan.create', compact('alats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_penyewa' => 'required|string|max:255',
            'alat_outdoor_id' => 'required', 
            'tgl_sewa' => 'required|date',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_sewa',
        ]);

        $alat = AlatOutdoor::findOrFail($request->alat_outdoor_id);

        $tglSewa = Carbon::parse($request->tgl_sewa);
        $tglKembali = Carbon::parse($request->tgl_kembali);
        $durasi = $tglSewa->diffInDays($tglKembali);
        if ($durasi == 0) { $durasi = 1; }

        $sewa = Penyewaan::create([
            'user_id'         => auth()->user()->id ?? 1, 
            'alat_id'         => $request->alat_outdoor_id,
            'tanggal_sewa'    => $request->tgl_sewa,
            'tanggal_kembali' => $request->tgl_kembali,
            'total_biaya'     => $durasi * $alat->harga_sewa,
        ]);

        session()->put('nama_pelanggan_' . $sewa->id, $request->nama_penyewa);

        return redirect()->route('penyewaan.index')->with('success', 'Transaksi sewa berhasil disimpan!');
    }

    /**
     * Menampilkan form untuk mengedit transaksi sewa
     */
    public function edit($id)
    {
        $penyewaan = Penyewaan::findOrFail($id);
        $alats = AlatOutdoor::all();
        
        return view('penyewaan.edit', compact('penyewaan', 'alats'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_penyewa' => 'required|string|max:255',
            'alat_outdoor_id' => 'required', 
            'tgl_sewa' => 'required|date',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_sewa',
        ]);

        $penyewaan = Penyewaan::findOrFail($id);
        $alat = AlatOutdoor::findOrFail($request->alat_outdoor_id);

        $tglSewa = Carbon::parse($request->tgl_sewa);
        $tglKembali = Carbon::parse($request->tgl_kembali);
        $durasi = $tglSewa->diffInDays($tglKembali);
        if ($durasi == 0) { $durasi = 1; }

        $penyewaan->update([
            'alat_id'         => $request->alat_outdoor_id,
            'tanggal_sewa'    => $request->tgl_sewa,
            'tanggal_kembali' => $request->tgl_kembali,
            'total_biaya'     => $durasi * $alat->harga_sewa,
        ]);

        // Update nama penyewa terbaru di session
        session()->put('nama_pelanggan_' . $id, $request->nama_penyewa);

        return redirect()->route('penyewaan.index')->with('success', 'Transaksi penyewaan berhasil diperbarui!');
    }

    /**
     * Menghapus data transaksi sewa
     */
    public function destroy($id)
{
    // Hapus dulu data pengembalian yang terkait (jika ada)
    \App\Models\Pengembalian::where('penyewaan_id', $id)->delete();
    
    // Baru hapus penyewaannya
    \App\Models\Penyewaan::findOrFail($id)->delete();

    return redirect()->route('penyewaan.index')->with('success', 'Transaksi berhasil dihapus!');
}
}