@extends('layouts.app')

@section('title', 'Daftar Alat')

@section('content')
<div class="mb-4">
    <h1 class="page-title mb-0"><i class="bi bi-search"></i> Daftar Alat Tersedia</h1>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('peminjam.alats.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Cari Alat</label>
                <input type="text" class="form-control" id="search" name="search" placeholder="Nama alat..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <label for="kategori_id" class="form-label">Kategori</label>
                <select class="form-select" id="kategori_id" name="kategori_id">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Cari
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row">
    @forelse($alats as $alat)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $alat->nama }}</h5>
                    <p class="text-muted">{{ $alat->kategori->nama }}</p>
                    
                    <p class="card-text">{{ substr($alat->deskripsi ?? 'Tidak ada deskripsi', 0, 100) }}...</p>
                    
                    <div class="mb-3">
                        <small class="text-muted">Stok Tersedia:</small>
                        <h6><span class="badge bg-info">{{ $alat->jumlah_tersedia }} unit</span></h6>
                    </div>

                    <small class="text-muted d-block mb-3">Lokasi: {{ $alat->lokasi ?? 'Tidak ada' }}</small>

                    <div class="d-flex gap-2">
                        <a href="{{ route('peminjam.alats.show', $alat) }}" class="btn btn-sm btn-info flex-grow-1">
                            <i class="bi bi-eye"></i> Lihat Detail
                        </a>
                        <a href="{{ route('peminjam.peminjamans.create', $alat) }}" class="btn btn-sm btn-primary flex-grow-1">
                            <i class="bi bi-plus"></i> Pinjam
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-warning text-center">
                <i class="bi bi-exclamation-triangle"></i> Tidak ada alat yang tersedia
            </div>
        </div>
    @endforelse
</div>

<div class="row mt-4">
    <div class="col-12">
        {{ $alats->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
