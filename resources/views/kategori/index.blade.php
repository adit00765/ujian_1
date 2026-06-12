@extends('layouts.app')

@section('title', 'Daftar Kategori Alat')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-dark">🗂️ Daftar Kategori Alat</h2>
        <a class="btn btn-primary shadow-sm" href="{{ route('kategori.create') }}">+ Tambah Kategori</a>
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
                            <th>Nama Kategori Alat</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kategoris as $index => $kat)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}.</td>
                            <td class="fw-semibold">{{ $kat->nama_kategori }}</td>
                            <td class="text-center">
                                <a href="{{ route('kategori.edit', $kat->id) }}" class="btn btn-sm btn-warning me-1">Edit</a>
                                
                                <form action="{{ route('kategori.destroy', $kat->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus kategori ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">Belum ada data kategori alat outdoor.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div> 
@endsection