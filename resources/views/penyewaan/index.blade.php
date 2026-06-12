@extends('layouts.app')

@section('title', 'Data Penyewaan')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-dark">📋 Data Penyewaan</h2>
        <a class="btn btn-primary shadow-sm" href="{{ route('penyewaan.create') }}">+ Tambah Penyewaan</a>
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
                            <th>Tgl Sewa</th>
                            <th>Tgl Kembali</th>
                            <th>Total Biaya</th>
                            <th class="text-center">Status</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penyewaan as $index => $p)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}.</td>
                            <td class="fw-semibold">{{ session('nama_pelanggan_' . $p->id, $p->user->name ?? 'N/A') }}</td>
                            <td>{{ $p->alatOutdoor->nama_alat ?? 'N/A' }}</td>
                            <td>{{ $p->tanggal_sewa }}</td>
                            <td>{{ $p->tanggal_kembali }}</td>
                            <td>Rp {{ number_format($p->total_biaya, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @if($p->pengembalian)
                                    <span class="badge bg-success">Dikembalikan</span>
                                @else
                                    <span class="badge bg-primary">Disewa</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('penyewaan.edit', $p->id) }}" class="btn btn-sm btn-warning me-1">Edit</a>
                                <form action="{{ route('penyewaan.destroy', $p->id) }}" method="post" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada data penyewaan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection