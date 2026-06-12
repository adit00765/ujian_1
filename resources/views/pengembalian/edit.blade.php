@extends('layouts.app')

@section('title', 'Edit Pengembalian')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-dark">Edit Pengembalian</h5>
            </div>
            
            <div class="card-body p-4">
                <form action="{{ route('pengembalian.update', $pengembalian->id) }}" method="post">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Data Penyewaan</label>
                        <select class="form-select" name="penyewaan_id" required>
                            @foreach($penyewaan as $item)
                            <option value="{{ $item->id }}" @selected($pengembalian->penyewaan_id == $item->id)>
                                Nota #{{ $item->id }} - {{ session('nama_pelanggan_' . $item->id, $item->user->name ?? 'N/A') }} ({{ $item->alatOutdoor->nama_alat ?? 'N/A' }})
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tanggal Dikembalikan</label>
                        <input class="form-control" type="date" name="tanggal_dikembalikan" value="{{ $pengembalian->tanggal_kembali }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status Kondisi Alat</label>
                        <select class="form-select" name="status_kondisi" required>
                            <option value="Lengkap/Baik" @selected($pengembalian->kondisi == 'Lengkap/Baik')>Lengkap / Baik</option>
                            <option value="Rusak"        @selected($pengembalian->kondisi == 'Rusak')>Rusak</option>
                            <option value="Hilang"       @selected($pengembalian->kondisi == 'Hilang')>Hilang</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Denda (Rp)</label>
                        <input class="form-control" type="number" name="denda" value="{{ $pengembalian->denda }}" min="0" required>
                    </div>
                    
                    <div class="d-flex justify-content-between pt-2">
                        <a href="{{ route('pengembalian.index') }}" class="btn btn-secondary px-4">Kembali</a>
                        <button class="btn btn-primary px-4" type="submit">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection