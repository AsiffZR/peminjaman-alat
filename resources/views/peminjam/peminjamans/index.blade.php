@extends('layouts.app')

@section('title', 'Peminjaman Saya')

@section('content')
<div class="mb-4">
    <h1 class="page-title mb-0"><i class="bi bi-box-seam"></i> Peminjaman Saya</h1>
</div>

<ul class="nav nav-tabs mb-4" role="tablist">
    <li class="nav-item">
        <a class="nav-link active" data-bs-toggle="tab" href="#pending">
            <i class="bi bi-clock"></i> Pending
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#aktif">
            <i class="bi bi-hourglass"></i> Aktif
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="tab" href="#selesai">
            <i class="bi bi-check-circle"></i> Selesai
        </a>
    </li>
</ul>

<div class="tab-content">
    <div id="pending" class="tab-pane fade show active">
        <div class="row">
            @forelse($peminjamans->filter(fn($p) => $p->status === 'pending') as $p)
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card">
                        <div class="card-header bg-warning">
                            <small>PENDING - Menunggu Persetujuan</small>
                        </div>
                        <div class="card-body">
                            <h6>{{ $p->alat->nama }}</h6>
                            <p class="text-muted small">{{ $p->jumlah }} unit</p>
                            
                            <div class="d-flex gap-2">
                                <a href="{{ route('peminjam.peminjamans.show', $p) }}" class="btn btn-sm btn-info flex-grow-1">
                                    <i class="bi bi-eye"></i> Lihat
                                </a>
                                <form action="{{ route('peminjam.peminjamans.destroy', $p) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Batalkan?')">
                                        <i class="bi bi-x"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">Tidak ada peminjaman pending</div>
                </div>
            @endforelse
        </div>
    </div>

    <div id="aktif" class="tab-pane fade">
        <div class="row">
            @forelse($peminjamans->filter(fn($p) => $p->status === 'disetujui') as $p)
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card">
                        <div class="card-header bg-success">
                            <small>DISETUJUI - Sedang Dipinjam</small>
                        </div>
                        <div class="card-body">
                            <h6>{{ $p->alat->nama }}</h6>
                            <p class="text-muted small">{{ $p->jumlah }} unit</p>
                            <small>Kembali: <strong>{{ $p->tanggal_pengembalian_rencana->format('d-m-Y') }}</strong></small>
                            
                            @if($p->isOverdue())
                                <div class="alert alert-danger mt-2 py-1 px-2" style="font-size: 0.85rem;">
                                    <i class="bi bi-exclamation"></i> Terlambat!
                                </div>
                            @endif

                            <a href="{{ route('peminjam.peminjamans.show', $p) }}" class="btn btn-sm btn-info w-100 mt-2">
                                <i class="bi bi-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">Tidak ada peminjaman aktif</div>
                </div>
            @endforelse
        </div>
    </div>

    <div id="selesai" class="tab-pane fade">
        <div class="row">
            @forelse($peminjamans->filter(fn($p) => $p->status === 'dikembalikan') as $p)
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card">
                        <div class="card-header bg-info">
                            <small>DIKEMBALIKAN - Selesai</small>
                        </div>
                        <div class="card-body">
                            <h6>{{ $p->alat->nama }}</h6>
                            <p class="text-muted small">{{ $p->jumlah }} unit</p>
                            <small>Tanggal Kembali: <strong>{{ $p->tanggal_pengembalian_aktual->format('d-m-Y') }}</strong></small>
                            <a href="{{ route('peminjam.peminjamans.show', $p) }}" class="btn btn-sm btn-info w-100 mt-2">
                                <i class="bi bi-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">Tidak ada riwayat peminjaman</div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
