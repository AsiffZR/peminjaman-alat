@extends('layouts.app')

@section('title', 'Ajukan Peminjaman')

@section('content')
<div class="mb-4">
    <h1 class="page-title mb-0"><i class="bi bi-plus-circle"></i> Ajukan Peminjaman</h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Form Peminjaman</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('peminjam.peminjamans.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Alat</label>
                        <div class="form-control" style="background-color: #f8f9fa;">
                            <strong>{{ $alat->nama }}</strong>
                            <small class="text-muted d-block">{{ $alat->kategori->nama }}</small>
                        </div>
                        <input type="hidden" name="alat_id" value="{{ $alat->id }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi Alat</label>
                        <p class="text-muted">{{ $alat->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Stok Tersedia: <strong>{{ $alat->jumlah_tersedia }} unit</strong>
                    </div>

                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah Peminjaman</label>
                        <input type="number" class="form-control @error('jumlah') is-invalid @enderror" id="jumlah" name="jumlah" min="1" max="{{ $alat->jumlah_tersedia }}" value="{{ old('jumlah', 1) }}" required>
                        @error('jumlah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tanggal_pengembalian_rencana" class="form-label">Tanggal Pengembalian Rencana</label>
                        <input type="date" class="form-control @error('tanggal_pengembalian_rencana') is-invalid @enderror" id="tanggal_pengembalian_rencana" name="tanggal_pengembalian_rencana" value="{{ old('tanggal_pengembalian_rencana') }}" required>
                        @error('tanggal_pengembalian_rencana') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <small class="text-muted">Pilih tanggal pengembalian yang direncanakan</small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2"></i> Ajukan Peminjaman
                        </button>
                        <a href="{{ route('peminjam.alats.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Alat</h5>
            </div>
            <div class="card-body">
                <p><strong>Kategori:</strong></p>
                <p class="text-muted">{{ $alat->kategori->nama }}</p>

                <p><strong>Lokasi:</strong></p>
                <p class="text-muted">{{ $alat->lokasi ?? 'Tidak ada' }}</p>

                <p><strong>Kondisi:</strong></p>
                <p>
                    <span class="badge
                        @if($alat->kondisi === 'baik') bg-success
                        @elseif($alat->kondisi === 'rusak') bg-danger
                        @else bg-warning
                        @endif
                    ">
                        {{ ucfirst(str_replace('_', ' ', $alat->kondisi)) }}
                    </span>
                </p>

                <p><strong>Total Unit:</strong></p>
                <h5><span class="badge bg-info">{{ $alat->jumlah }}</span></h5>
            </div>
        </div>

        <div class="alert alert-warning mt-3">
            <h6><i class="bi bi-exclamation-triangle"></i> Perhatian</h6>
            <small>
                Pastikan Anda akan mengembalikan alat sesuai dengan tanggal yang telah ditentukan. 
                Keterlambatan dapat berakibat pada denda sesuai kebijakan.
            </small>
        </div>
    </div>
</div>
@endsection
