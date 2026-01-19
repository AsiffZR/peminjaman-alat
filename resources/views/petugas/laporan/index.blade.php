@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<h1 class="page-title"><i class="bi bi-file-earmark-text"></i> Laporan</h1>

<div class="row">
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-box-seam" style="font-size: 2rem; color: #4e73df;"></i>
                <h5 class="mt-3">Laporan Peminjaman</h5>
                <p class="text-muted">Lihat dan cetak laporan peminjaman</p>
                <a href="{{ route('petugas.laporan.peminjaman') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-arrow-right"></i> Buka
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-arrow-counterclockwise" style="font-size: 2rem; color: #1cc88a;"></i>
                <h5 class="mt-3">Laporan Pengembalian</h5>
                <p class="text-muted">Lihat dan cetak laporan pengembalian</p>
                <a href="{{ route('petugas.laporan.pengembalian') }}" class="btn btn-success btn-sm">
                    <i class="bi bi-arrow-right"></i> Buka
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-file-earmark-pdf" style="font-size: 2rem; color: #e74c3c;"></i>
                <h5 class="mt-3">Unduh Laporan</h5>
                <p class="text-muted">Export laporan dalam format PDF</p>
                <button type="button" class="btn btn-danger btn-sm" disabled>
                    <i class="bi bi-download"></i> Segera Hadir
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
