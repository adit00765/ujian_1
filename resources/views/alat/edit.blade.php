@extends('layouts.app')

@section('title', 'Edit Alat Outdoor')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-dark">Edit Data Alat Outdoor</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('alat.update', $alat->id) }}" method="post">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="kategori_id" class="form-label fw-bold">Kategori Alat</label>
                        <select class="form-select" name="kategori_id" id="kategori_id" required>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ $alat->kategori_id == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="nama_alat" class="form-label fw-bold">Nama Alat</label>
                        <input class="form-control" type="text" id="nama_alat" name="nama_alat" value="{{ old('nama_alat', $alat->nama_alat) }}" placeholder="Masukkan nama alat" required>
                    </div>

                    <div class="mb-3">
                        <label for="stok" class="form-label fw-bold">Stok Alat</label>
                        <input class="form-control" type="number" id="stok" name="stok" value="{{ old('stok', $alat->stok) }}" placeholder="Masukkan jumlah stok" min="0" required>
                    </div>

                    <div class="mb-3">
                        <label for="harga_sewa" class="form-label fw-bold">Harga Sewa / Hari</label>
                        <input class="form-control" type="number" id="harga_sewa" name="harga_sewa" value="{{ old('harga_sewa', $alat->harga_sewa) }}" placeholder="Masukkan harga sewa" min="0" required>
                    </div>

                    <div class="d-flex justify-content-between pt-2">
                        <a href="{{ route('alat.index') }}" class="btn btn-secondary px-4">Kembali</a>
                        <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection