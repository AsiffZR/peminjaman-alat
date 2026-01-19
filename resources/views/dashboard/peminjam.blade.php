@extends('layouts.app')

@section('title', 'Dashboard Peminjam')

@section('content')
<h1 class="page-title"><i class="bi bi-speedometer2"></i> Dashboard Saya</h1>

<div class="row mb-4">
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card">
            <h3><i class="bi bi-hourglass"></i> Aktif</h3>
            <div class="value">{{ $peminjamanAktif->count() }}</div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card">
            <h3><i class="bi bi-clock"></i> Pending</h3>
            <div class="value">{{ $peminjamanPending->count() }}</div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card">
            <h3><i class="bi bi-check-circle"></i> Selesai</h3>
            <div class="value">{{ $peminjamanSelesai }}</div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3 mb-3">
        <a href="{{ route('peminjam.alats.index') }}" class="card stat-card text-decoration-none">
            <h3><i class="bi bi-search"></i> Cari Alat</h3>
            <div class="value" style="font-size: 1.2rem;">→</div>
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-box-seam"></i> Peminjaman Aktif</h5>
            </div>
            <div class="card-body">
                @forelse($peminjamanAktif as $p)
                    <div class="border-bottom pb-3 mb-3">
                        <h6>{{ $p->alat->nama }}</h6>
                        <small class="text-muted">
                            {{ $p->jumlah }} unit | 
                            Kembali: {{ $p->tanggal_pengembalian_rencana->format('d-m-Y') }}
                            @if($p->isOverdue())
                                <span class="badge bg-danger ms-2">Terlambat!</span>
                            @endif
                        </small>
                    </div>
                @empty
                    <p class="text-muted text-center">Tidak ada peminjaman aktif</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Pengajuan Pending</h5>
            </div>
            <div class="card-body">
                @forelse($peminjamanPending as $p)
                    <div class="border-bottom pb-3 mb-3">
                        <h6>{{ $p->alat->nama }}</h6>
                        <small class="text-muted">{{ $p->jumlah }} unit | Menunggu persetujuan</small>
                        <div class="mt-2">
                            <form action="{{ route('peminjam.peminjamans.destroy', $p) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Batalkan pengajuan ini?')">
                                    <i class="bi bi-x"></i> Batalkan
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center">Tidak ada pengajuan pending</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('peminjam.alats.index') }}" class="btn btn-primary btn-lg">
        <i class="bi bi-plus-circle"></i> Ajukan Peminjaman Baru
    </a>
</div>
@endsection
