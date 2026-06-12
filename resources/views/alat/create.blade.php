@extends('layouts.app')

@section('title', 'Tambah Alat Outdoor')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-dark">Form Tambah Alat Outdoor</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('alat.store') }}" method="POST">
                    @csrf 

                    <div class="mb-3">
                        <label for="kategori_id" class="form-label fw-bold">Kategori Alat</label>
                        <select name="kategori_id" id="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="nama_alat" class="form-label fw-bold">Nama Alat</label>
                        <input type="text" name="nama_alat" id="nama_alat" class="form-control @error('nama_alat') is-invalid @enderror" placeholder="Contoh: Tenda Dome 4 Orang" value="{{ old('nama_alat') }}" required>
                        @error('nama_alat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="stok" class="form-label fw-bold">Jumlah Stok</label>
                        <input type="number" name="stok" id="stok" class="form-control @error('stok') is-invalid @enderror" placeholder="Masukkan jumlah stok" value="{{ old('stok') }}" min="0" required>
                        @error('stok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="harga_sewa" class="form-label fw-bold">Harga Sewa / Hari</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="harga_sewa" id="harga_sewa" class="form-control @error('harga_sewa') is-invalid @enderror" placeholder="Masukkan harga sewa" value="{{ old('harga_sewa') }}" min="0" required>
                        </div>
                        @error('harga_sewa')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between pt-2">
                        <a href="{{ route('alat.index') }}" class="btn btn-secondary px-4">Kembali</a>
                        <button type="submit" class="btn btn-primary px-4">Simpan Data Alat</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection