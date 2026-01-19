@extends('layouts.app')

@section('title', 'Data Pengembalian')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0"><i class="bi bi-arrow-counterclockwise"></i> Data Pengembalian</h1>
    <a href="{{ route('petugas.pengembalians.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Catat Pengembalian
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th>Tgl. Pengembalian</th>
                        <th>Jumlah Dikembalikan</th>
                        <th>Kondisi</th>
                        <th>Denda</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengembalians as $p)
                        <tr>
                            <td><strong>{{ $p->peminjaman->user->name }}</strong></td>
                            <td>{{ $p->peminjaman->alat->nama }}</td>
                            <td>{{ $p->tanggal_pengembalian->format('d-m-Y') }}</td>
                            <td>{{ $p->jumlah_dikembalikan }} unit</td>
                            <td>
                                <span class="badge {{ $p->kondisi_alat === 'baik' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($p->kondisi_alat) }}
                                </span>
                            </td>
                            <td>
                                @if($p->denda > 0)
                                    <strong class="text-danger">Rp {{ number_format($p->denda, 0, ',', '.') }}</strong>
                                @else
                                    <span class="text-success">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('petugas.pengembalians.show', $p) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Tidak ada data pengembalian</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $pengembalians->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
