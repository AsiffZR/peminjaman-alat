@extends('layouts.app')

@section('title', 'Detail Pengembalian')

@section('content')
<div class="mb-4">
    <h1 class="page-title mb-0"><i class="bi bi-box-seam"></i> Detail Pengembalian</h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Pengembalian</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted">Peminjam</label>
                        <h6>{{ $pengembalian->peminjaman->user->name }}</h6>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted">Alat</label>
                        <h6>{{ $pengembalian->peminjaman->alat->nama }}</h6>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted">Jumlah Peminjaman</label>
                        <h6>{{ $pengembalian->peminjaman->jumlah }} unit</h6>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted">Jumlah Dikembalikan</label>
                        <h6>{{ $pengembalian->jumlah_dikembalikan }} unit</h6>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted">Tanggal Peminjaman</label>
                        <h6>{{ $pengembalian->peminjaman->tanggal_peminjaman->format('d-m-Y') }}</h6>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted">Tanggal Pengembalian</label>
                        <h6>{{ $pengembalian->tanggal_pengembalian->format('d-m-Y') }}</h6>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted">Kondisi Alat</label>
                        <h6>
                            <span class="badge {{ $pengembalian->kondisi_alat === 'baik' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($pengembalian->kondisi_alat) }}
                            </span>
                        </h6>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted">Denda</label>
                        <h6>
                            @if($pengembalian->denda > 0)
                                <strong class="text-danger">Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}</strong>
                            @else
                                <span class="text-success">Tidak ada</span>
                            @endif
                        </h6>
                    </div>
                </div>

                @if($pengembalian->catatan)
                    <hr>
                    <div class="mb-3">
                        <label class="text-muted">Catatan</label>
                        <p>{{ $pengembalian->catatan }}</p>
                    </div>
                @endif

                @if($pengembalian->petugasPenerima)
                    <hr>
                    <div class="mb-3">
                        <label class="text-muted">Diterima Oleh</label>
                        <p>{{ $pengembalian->petugasPenerima->name }} ({{ $pengembalian->petugasPenerima->email }})</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Data Peminjaman</h5>
            </div>
            <div class="card-body">
                <p><strong>Peminjam:</strong></p>
                <p class="text-muted">{{ $pengembalian->peminjaman->user->name }}</p>

                <p><strong>Email:</strong></p>
                <p class="text-muted">{{ $pengembalian->peminjaman->user->email }}</p>

                <p><strong>No. Telp:</strong></p>
                <p class="text-muted">{{ $pengembalian->peminjaman->user->no_telp }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
