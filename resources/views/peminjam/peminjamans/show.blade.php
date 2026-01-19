@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="mb-4">
    <a href="{{ route('peminjam.peminjamans.index') }}" class="btn btn-secondary mb-3">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <h1 class="page-title mb-0"><i class="bi bi-box-seam"></i> Detail Peminjaman</h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Peminjaman</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted">Alat</label>
                        <h6>{{ $peminjaman->alat->nama }}</h6>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted">Kategori</label>
                        <h6>{{ $peminjaman->alat->kategori->nama }}</h6>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted">Jumlah</label>
                        <h6>{{ $peminjaman->jumlah }} unit</h6>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted">Status</label>
                        <h6>
                            @if($peminjaman->status === 'pending')
                                <span class="badge bg-warning">Menunggu Persetujuan</span>
                            @elseif($peminjaman->status === 'disetujui')
                                <span class="badge bg-success">Disetujui</span>
                            @elseif($peminjaman->status === 'ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                            @else
                                <span class="badge bg-info">Dikembalikan</span>
                            @endif
                        </h6>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <label class="text-muted">Tanggal Peminjaman</label>
                        <h6>{{ $peminjaman->tanggal_peminjaman->format('d-m-Y') }}</h6>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted">Tanggal Pengembalian Rencana</label>
                        <h6>{{ $peminjaman->tanggal_pengembalian_rencana->format('d-m-Y') }}</h6>
                    </div>
                </div>

                @if($peminjaman->tanggal_pengembalian_aktual)
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="text-muted">Tanggal Pengembalian Aktual</label>
                            <h6>{{ $peminjaman->tanggal_pengembalian_aktual->format('d-m-Y') }}</h6>
                        </div>
                    </div>
                @endif

                @if($peminjaman->keterangan && $peminjaman->status === 'ditolak')
                    <hr>
                    <div class="alert alert-danger">
                        <strong>Alasan Penolakan:</strong>
                        <p>{{ $peminjaman->keterangan }}</p>
                    </div>
                @endif
            </div>
        </div>

        @if($peminjaman->pengembalian)
            <div class="card mt-3">
                <div class="card-header bg-info">
                    <h5 class="mb-0">Data Pengembalian</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted">Jumlah Dikembalikan</label>
                            <h6>{{ $peminjaman->pengembalian->jumlah_dikembalikan }} unit</h6>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Kondisi</label>
                            <h6>
                                <span class="badge {{ $peminjaman->pengembalian->kondisi_alat === 'baik' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($peminjaman->pengembalian->kondisi_alat) }}
                                </span>
                            </h6>
                        </div>
                    </div>

                    @if($peminjaman->pengembalian->denda > 0)
                        <div class="alert alert-warning">
                            <strong>Denda Keterlambatan:</strong> Rp {{ number_format($peminjaman->pengembalian->denda, 0, ',', '.') }}
                        </div>
                    @endif

                    @if($peminjaman->pengembalian->catatan)
                        <div class="row">
                            <div class="col-md-12">
                                <label class="text-muted">Catatan</label>
                                <p>{{ $peminjaman->pengembalian->catatan }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Ringkasan</h5>
            </div>
            <div class="card-body">
                <p><strong>Nomor Peminjaman:</strong></p>
                <p class="text-muted">#{{ str_pad($peminjaman->id, 5, '0', STR_PAD_LEFT) }}</p>

                <p><strong>Lama Peminjaman:</strong></p>
                <p class="text-muted">{{ $peminjaman->tanggal_pengembalian_rencana->diffInDays($peminjaman->tanggal_peminjaman) }} hari</p>

                <p><strong>Lokasi Alat:</strong></p>
                <p class="text-muted">{{ $peminjaman->alat->lokasi ?? 'Tidak ada' }}</p>
            </div>
        </div>

        @if($peminjaman->status === 'pending')
            <div class="alert alert-info mt-3">
                <i class="bi bi-info-circle"></i>
                <strong>Status:</strong> Pengajuan Anda sedang menunggu persetujuan dari petugas.
            </div>

            <form action="{{ route('peminjam.peminjamans.destroy', $peminjaman) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Batalkan pengajuan ini?')">
                    <i class="bi bi-x"></i> Batalkan Pengajuan
                </button>
            </form>
        @endif
    </div>
</div>
@endsection
