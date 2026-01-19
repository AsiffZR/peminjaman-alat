@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="mb-4">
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
                        <label class="text-muted">Peminjam</label>
                        <h6>{{ $peminjaman->user->name }}</h6>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted">Email</label>
                        <h6>{{ $peminjaman->user->email }}</h6>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted">No. Identitas</label>
                        <h6>{{ $peminjaman->user->no_identitas }}</h6>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted">No. Telepon</label>
                        <h6>{{ $peminjaman->user->no_telp }}</h6>
                    </div>
                </div>

                <hr>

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
                                <span class="badge bg-warning">Pending</span>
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

                @if($peminjaman->keterangan)
                    <hr>
                    <div class="mb-3">
                        <label class="text-muted">Keterangan</label>
                        <p>{{ $peminjaman->keterangan }}</p>
                    </div>
                @endif
            </div>
        </div>

        @if($peminjaman->status === 'pending')
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Aksi</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form action="{{ route('petugas.peminjamans.approve', $peminjaman) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-check2"></i> Setujui Peminjaman
                                </button>
                            </form>
                        </div>
                        <div class="col-md-6">
                            <button type="button" class="btn btn-danger w-100" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                <i class="bi bi-x"></i> Tolak Peminjaman
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Alat</h5>
            </div>
            <div class="card-body">
                <p><strong>Deskripsi:</strong></p>
                <p class="text-muted">{{ $peminjaman->alat->deskripsi ?? 'Tidak ada deskripsi' }}</p>

                <p><strong>Stok Tersedia:</strong></p>
                <h4><span class="badge bg-info">{{ $peminjaman->alat->jumlah_tersedia }}</span> unit</h4>

                <p><strong>Lokasi:</strong></p>
                <p class="text-muted">{{ $peminjaman->alat->lokasi ?? 'Tidak ada' }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Peminjaman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('petugas.peminjamans.reject', $peminjaman) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Alasan Penolakan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
