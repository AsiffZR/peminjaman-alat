@extends('layouts.app')

@section('title', 'Kelola Alat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0"><i class="bi bi-tools"></i> Kelola Alat</h1>
    <a href="{{ route('admin.alats.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Alat
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nama Alat</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Tersedia</th>
                        <th>Kondisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alats as $alat)
                        <tr>
                            <td><strong>{{ $alat->nama }}</strong></td>
                            <td>{{ $alat->kategori->nama }}</td>
                            <td>{{ $alat->jumlah }}</td>
                            <td><span class="badge bg-info">{{ $alat->jumlah_tersedia }}</span></td>
                            <td>
                                <span class="badge
                                    @if($alat->kondisi === 'baik') bg-success
                                    @elseif($alat->kondisi === 'rusak') bg-danger
                                    @else bg-warning
                                    @endif
                                ">
                                    {{ ucfirst(str_replace('_', ' ', $alat->kondisi)) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.alats.edit', $alat) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.alats.destroy', $alat) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus alat ini?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada data alat</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $alats->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection
