@extends('layouts.app')

@section('title', 'Tambah Penyewaan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-dark">Form Tambah Penyewaan</h5>
            </div>
            <div class="card-body">
                @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
                @endif

                <form action="{{ route('penyewaan.store') }}" method="post">
                    @csrf

                    <div class="mb-3">
                        <label for="nama_penyewa" class="form-label fw-bold">Nama Penyewa</label>
                        <input type="text" class="form-control @error('nama_penyewa') is-invalid @enderror" id="nama_penyewa" name="nama_penyewa" value="{{ old('nama_penyewa') }}" placeholder="Masukkan nama penyewa" required>
                        @error('nama_penyewa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="alat_outdoor_id" class="form-label fw-bold">Pilih Alat Outdoor</label>
                        <select class="form-select @error('alat_outdoor_id') is-invalid @enderror" id="alat_outdoor_id" name="alat_outdoor_id" required>
                            <option value="">Pilih Alat</option>
                            @foreach($alats as $alat)
                            <option value="{{ $alat->id }}" {{ old('alat_outdoor_id') == $alat->id ? 'selected' : '' }}>
                                {{ $alat->nama_alat }} (Stok: {{ $alat->stok }}) — Rp {{ number_format($alat->harga_sewa, 0, ',', '.') }}/hari
                            </option>
                            @endforeach
                        </select>
                        @error('alat_outdoor_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tgl_sewa" class="form-label fw-bold">Tanggal Sewa</label>
                        <input class="form-control @error('tgl_sewa') is-invalid @enderror" type="date" id="tgl_sewa" name="tgl_sewa" value="{{ old('tgl_sewa', date('Y-m-d')) }}" required>
                        @error('tgl_sewa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tgl_kembali" class="form-label fw-bold">Tanggal Kembali</label>
                        <input class="form-control @error('tgl_kembali') is-invalid @enderror" type="date" id="tgl_kembali" name="tgl_kembali" value="{{ old('tgl_kembali') }}" required>
                        @error('tgl_kembali')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between pt-2">
                        <a href="{{ route('penyewaan.index') }}" class="btn btn-secondary px-4">Kembali</a>
                        <button type="submit" class="btn btn-primary px-4">Simpan Penyewaan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
