@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<h1 class="page-title"><i class="bi bi-speedometer2"></i> Dashboard Admin</h1>

<div class="row mb-4">
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card">
            <h3><i class="bi bi-people"></i> Total User</h3>
            <div class="value">{{ $totalUsers }}</div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card">
            <h3><i class="bi bi-tools"></i> Total Alat</h3>
            <div class="value">{{ $totalAlat }}</div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card">
            <h3><i class="bi bi-hourglass"></i> Peminjaman Pending</h3>
            <div class="value">{{ $peminjamanPending }}</div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card">
            <h3><i class="bi bi-check2"></i> Alat Tersedia</h3>
            <div class="value">{{ $alatTersedia }}</div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-link-45deg"></i> Menu Cepat</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <a href="{{ route('admin.users.create') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-person-plus"></i> Tambah User Baru
                    </a>
                    <a href="{{ route('admin.kategoris.create') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-tag"></i> Tambah Kategori
                    </a>
                    <a href="{{ route('admin.alats.create') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-tools"></i> Tambah Alat
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Sistem</h5>
            </div>
            <div class="card-body">
                <p><strong>Aplikasi:</strong> Sistem Peminjaman Alat</p>
                <p><strong>Versi:</strong> 1.0</p>
                <p><strong>Database:</strong> SQLite</p>
                <p><strong>PHP Version:</strong> 8.4.1</p>
                <p class="mb-0"><strong>Status:</strong> <span class="badge bg-success">Aktif</span></p>
            </div>
        </div>
    </div>
</div>
@endsection
