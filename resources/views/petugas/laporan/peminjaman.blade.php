@extends('layouts.app')

@section('title', 'Laporan Peminjaman')

@section('content')
<div class="mb-4">
    <h1 class="page-title mb-0"><i class="bi bi-box-seam"></i> Laporan Peminjaman</h1>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('petugas.laporan.peminjaman') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="start_date" class="form-label">Dari Tanggal</label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-3">
                <label for="end_date" class="form-label">Sampai Tanggal</label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    <option value="dikembalikan" {{ request('status') === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th>Jumlah</th>
                        <th>Tgl. Pinjam</th>
                        <th>Tgl. Kembali Rencana</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $p)
                        <tr>
                            <td>{{ $p->user->name }}</td>
                            <td>{{ $p->alat->nama }}</td>
                            <td>{{ $p->jumlah }}</td>
                            <td>{{ $p->tanggal_peminjaman->format('d-m-Y') }}</td>
                            <td>{{ $p->tanggal_pengembalian_rencana->format('d-m-Y') }}</td>
                            <td>
                                @if($p->status === 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($p->status === 'disetujui')
                                    <span class="badge bg-success">Disetujui</span>
                                @elseif($p->status === 'ditolak')
                                    <span class="badge bg-danger">Ditolak</span>
                                @else
                                    <span class="badge bg-info">Dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $peminjamans->links('pagination::bootstrap-5') }}
        </div>

        <div class="mt-3">
            <a href="{{ route('petugas.laporan.cetak-peminjaman', request()->query()) }}" class="btn btn-danger" target="_blank">
                <i class="bi bi-printer"></i> Cetak Laporan
            </a>
        </div>
    </div>
</div>
@endsection
