@extends('layouts.app')

@section('title', 'Edit Transaksi Penyewaan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-dark">Edit Transaksi Penyewaan</h5>
            </div>
            
            <div class="card-body p-4">
                <form action="{{ route('penyewaan.update', $penyewaan->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nama_penyewa" class="form-label fw-bold">Nama Penyewa</label>
                        <input type="text" class="form-control @error('nama_penyewa') is-invalid @enderror" id="nama_penyewa" name="nama_penyewa" value="{{ old('nama_penyewa', session('nama_pelanggan_' . $penyewaan->id)) }}" required>
                        @error('nama_penyewa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="alat_outdoor_id" class="form-label fw-bold">Alat Outdoor</label>
                        <select class="form-select @error('alat_outdoor_id') is-invalid @enderror" id="alat_outdoor_id" name="alat_outdoor_id" required>
                            @foreach($alats as $alat)
                                <option value="{{ $alat->id }}" {{ old('alat_outdoor_id', $penyewaan->alat_id) == $alat->id ? 'selected' : '' }}>
                                    {{ $alat->nama_alat }} (Rp {{ number_format($alat->harga_sewa, 0, ',', '.') }}/hari)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tgl_sewa" class="form-label fw-bold">Tanggal Sewa</label>
                        <input type="date" class="form-control" id="tgl_sewa" name="tgl_sewa" value="{{ old('tgl_sewa', $penyewaan->tanggal_sewa) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="tgl_kembali" class="form-label fw-bold">Tanggal Kembali</label>
                        <input type="date" class="form-control" id="tgl_kembali" name="tgl_kembali" value="{{ old('tgl_kembali', $penyewaan->tanggal_kembali) }}" required>
                    </div>

                    <div class="d-flex justify-content-between pt-2">
                        <a href="{{ route('penyewaan.index') }}" class="btn btn-secondary px-4">Kembali</a>
                        <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection