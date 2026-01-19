@extends('layouts.app')

@section('title', 'Verifikasi Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0"><i class="bi bi-check2-all"></i> Verifikasi Peminjaman</h1>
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
                        <th>Tgl. Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamans as $p)
                        <tr>
                            <td><strong>{{ $p->user->name }}</strong></td>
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
                            <td>
                                <a href="{{ route('petugas.peminjamans.show', $p) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> Lihat
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Tidak ada data peminjaman</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $peminjamans->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
