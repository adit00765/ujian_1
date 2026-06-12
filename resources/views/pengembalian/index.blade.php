@extends('layouts.app')

@section('title', 'Data Pengembalian')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-dark">↩️ Data Pengembalian</h2>
        <a class="btn btn-primary shadow-sm" href="{{ route('pengembalian.create') }}">+ Tambah Pengembalian</a>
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
                            <th>Nama Penyewa</th>
                            <th>Nama Alat</th>
                            <th>Tgl Kembali</th>
                            <th>Kondisi</th>
                            <th>Denda</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengembalian as $index => $p)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}.</td>
                            <td class="fw-semibold">{{ session('nama_pelanggan_' . $p->penyewaan_id, $p->penyewaan->user->name ?? 'N/A') }}</td>
                            <td>{{ $p->penyewaan->alatOutdoor->nama_alat ?? 'N/A' }}</td>
                            <td>{{ $p->tanggal_kembali }}</td>
                            <td>
                                <span class="badge {{ $p->kondisi == 'Baik' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ $p->kondisi }}
                                </span>
                            </td>
                            <td>Rp {{ number_format($p->denda, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <a href="{{ route('pengembalian.edit', $p->id) }}" class="btn btn-sm btn-warning me-1">Edit</a>
                                <form action="{{ route('pengembalian.destroy', $p->id) }}" method="post" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data pengembalian.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection