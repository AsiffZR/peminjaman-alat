@extends('layouts.app')

@section('title', 'Laporan Pengembalian')

@section('content')
<div class="mb-4">
    <h1 class="page-title mb-0"><i class="bi bi-arrow-counterclockwise"></i> Laporan Pengembalian</h1>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('petugas.laporan.pengembalian') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="start_date" class="form-label">Dari Tanggal</label>
                <input type="date" class="form-control" id="start_date" name="start_date" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-4">
                <label for="end_date" class="form-label">Sampai Tanggal</label>
                <input type="date" class="form-control" id="end_date" name="end_date" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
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
                        <th>Dikembalikan</th>
                        <th>Tanggal Pengembalian</th>
                        <th>Kondisi</th>
                        <th>Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengembalians as $p)
                        <tr>
                            <td>{{ $p->peminjaman->user->name }}</td>
                            <td>{{ $p->peminjaman->alat->nama }}</td>
                            <td>{{ $p->jumlah_dikembalikan }} / {{ $p->peminjaman->jumlah }} unit</td>
                            <td>{{ $p->tanggal_pengembalian->format('d-m-Y') }}</td>
                            <td>
                                <span class="badge {{ $p->kondisi_alat === 'baik' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($p->kondisi_alat) }}
                                </span>
                            </td>
                            <td>
                                @if($p->denda > 0)
                                    <strong class="text-danger">Rp {{ number_format($p->denda, 0, ',', '.') }}</strong>
                                @else
                                    <span class="text-success">-</span>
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
            {{ $pengembalians->links('pagination::bootstrap-5') }}
        </div>

        <div class="mt-3">
            <a href="{{ route('petugas.laporan.cetak-pengembalian', request()->query()) }}" class="btn btn-danger" target="_blank">
                <i class="bi bi-printer"></i> Cetak Laporan
            </a>
        </div>
    </div>
</div>
@endsection
