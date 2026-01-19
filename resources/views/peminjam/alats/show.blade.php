@extends('layouts.app')

@section('title', 'Detail Alat')

@section('content')
<div class="mb-4">
    <a href="{{ route('peminjam.alats.index') }}" class="btn btn-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <h1 class="page-title mb-0"><i class="bi bi-tools"></i> {{ $alat->nama }}</h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted">Kategori</h6>
                <p class="mb-3">{{ $alat->kategori->nama }}</p>

                <h6 class="text-muted">Deskripsi</h6>
                <p class="mb-3">{{ $alat->deskripsi ?? 'Tidak ada deskripsi' }}</p>

                <h6 class="text-muted">Lokasi Penyimpanan</h6>
                <p class="mb-3">{{ $alat->lokasi ?? 'Tidak ada' }}</p>

                <h6 class="text-muted">Kondisi</h6>
                <p class="mb-0">
                    <span class="badge
                        @if($alat->kondisi === 'baik') bg-success
                        @elseif($alat->kondisi === 'rusak') bg-danger
                        @else bg-warning
                        @endif
                    ">
                        {{ ucfirst(str_replace('_', ' ', $alat->kondisi)) }}
                    </span>
                </p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Info Stok</h5>
            </div>
            <div class="card-body">
                <div class="stat-card">
                    <h3>Total Alat</h3>
                    <div class="value">{{ $alat->jumlah }}</div>
                </div>

                <hr>

                <div class="stat-card">
                    <h3>Stok Tersedia</h3>
                    <div class="value {{ $alat->jumlah_tersedia > 0 ? 'text-success' : 'text-danger' }}">
                        {{ $alat->jumlah_tersedia }}
                    </div>
                </div>

                @if($alat->jumlah_tersedia > 0)
                    <a href="{{ route('peminjam.peminjamans.create', $alat) }}" class="btn btn-primary w-100 mt-3">
                        <i class="bi bi-plus-circle"></i> Ajukan Peminjaman
                    </a>
                @else
                    <button class="btn btn-secondary w-100 mt-3" disabled>
                        <i class="bi bi-x"></i> Stok Habis
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
