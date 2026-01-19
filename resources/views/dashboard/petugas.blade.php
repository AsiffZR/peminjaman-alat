@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')
<h1 class="page-title"><i class="bi bi-speedometer2"></i> Dashboard Petugas</h1>

<div class="row mb-4">
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card">
            <h3><i class="bi bi-hourglass"></i> Peminjaman Pending</h3>
            <div class="value">{{ $peminjamanPending }}</div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card">
            <h3><i class="bi bi-check2"></i> Disetujui</h3>
            <div class="value">{{ $peminjamanDisetujui }}</div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card">
            <h3><i class="bi bi-exclamation"></i> Tertunda</h3>
            <div class="value">{{ $pengembalianTertunda }}</div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3 mb-3">
        <a href="{{ route('petugas.laporan.index') }}" class="card stat-card text-decoration-none">
            <h3><i class="bi bi-file-text"></i> Lihat Laporan</h3>
            <div class="value" style="font-size: 1.2rem;">→</div>
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-list"></i> Peminjaman Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Alat</th>
                                <th>Tgl. Pinjam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentPeminjaman as $p)
                                <tr>
                                    <td>{{ $p->user->name }}</td>
                                    <td>{{ $p->alat->nama }}</td>
                                    <td>{{ $p->tanggal_peminjaman->format('d-m-Y') }}</td>
                                    <td>
                                        @if($p->status === 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($p->status === 'disetujui')
                                            <span class="badge bg-success">Disetujui</span>
                                        @elseif($p->status === 'ditolak')
                                            <span class="badge bg-danger">Ditolak</span>
                                        @else
                                            <span class="badge bg-info">Dikembalikan</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Tidak ada data peminjaman</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-lightning"></i> Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('petugas.peminjamans.index') }}" class="btn btn-primary">
                        <i class="bi bi-check2-all"></i> Verifikasi Peminjaman
                    </a>
                    <a href="{{ route('petugas.pengembalians.create') }}" class="btn btn-primary">
                        <i class="bi bi-arrow-counterclockwise"></i> Catat Pengembalian
                    </a>
                    <a href="{{ route('petugas.laporan.peminjaman') }}" class="btn btn-primary">
                        <i class="bi bi-file-earmark-pdf"></i> Laporan Peminjaman
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
