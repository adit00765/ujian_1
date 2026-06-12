@extends('layouts.app')

@section('title', 'Daftar Alat Outdoor')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-dark">📦 Daftar Alat Outdoor</h2>
        <a class="btn btn-primary shadow-sm" href="{{ route('alat.create') }}">+ Tambah Alat Baru</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th>Nama Alat</th>
                            <th>Kategori</th>
                            <th width="12%" class="text-center">Stok</th>
                            <th>Harga Sewa / Hari</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alats as $index => $alat)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}.</td>
                            <td class="fw-semibold">{{ $alat->nama_alat }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $alat->kategori->nama_kategori }}</span>
                            </td>
                            <td class="text-center">
                                @if($alat->stok > 0)
                                    <span class="badge bg-success">{{ $alat->stok }} Unit</span>
                                @else
                                    <span class="badge bg-danger">Habis</span>
                                @endif
                            </td>
                            <td>Rp {{ number_format($alat->harga_sewa, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <a href="{{ route('alat.edit', $alat->id) }}" class="btn btn-sm btn-warning me-1">Edit</a>
                                <form action="{{ route('alat.destroy', $alat->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus alat ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data alat outdoor.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection