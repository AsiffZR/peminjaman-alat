@extends('layouts.app')

@section('title', 'Catat Pengembalian')

@section('content')
<div class="mb-4">
    <h1 class="page-title mb-0"><i class="bi bi-arrow-counterclockwise"></i> Catat Pengembalian</h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('petugas.pengembalians.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="peminjaman_id" class="form-label">Peminjaman</label>
                        <select class="form-select @error('peminjaman_id') is-invalid @enderror" id="peminjaman_id" name="peminjaman_id" required onchange="updatePeminjamanInfo()">
                            <option value="">Pilih Peminjaman</option>
                            @foreach($peminjamans as $p)
                                <option value="{{ $p->id }}" data-jumlah="{{ $p->jumlah }}">
                                    {{ $p->user->name }} - {{ $p->alat->nama }} ({{ $p->jumlah }} unit)
                                </option>
                            @endforeach
                        </select>
                        @error('peminjaman_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="alert alert-info d-none" id="peminjamanInfo"></div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_pengembalian" class="form-label">Tanggal Pengembalian</label>
                            <input type="date" class="form-control @error('tanggal_pengembalian') is-invalid @enderror" id="tanggal_pengembalian" name="tanggal_pengembalian" value="{{ old('tanggal_pengembalian', now()->toDateString()) }}">
                            @error('tanggal_pengembalian') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="jumlah_dikembalikan" class="form-label">Jumlah Dikembalikan</label>
                            <input type="number" class="form-control @error('jumlah_dikembalikan') is-invalid @enderror" id="jumlah_dikembalikan" name="jumlah_dikembalikan" min="1" required>
                            @error('jumlah_dikembalikan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="kondisi_alat" class="form-label">Kondisi Alat</label>
                        <select class="form-select @error('kondisi_alat') is-invalid @enderror" id="kondisi_alat" name="kondisi_alat" required>
                            <option value="baik">Baik</option>
                            <option value="rusak">Rusak</option>
                        </select>
                        @error('kondisi_alat') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="denda" class="form-label">Denda (Rp)</label>
                        <input type="number" class="form-control @error('denda') is-invalid @enderror" id="denda" name="denda" value="{{ old('denda', 0) }}" min="0" step="1000">
                        @error('denda') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="catatan" class="form-label">Catatan</label>
                        <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan" rows="3">{{ old('catatan') }}</textarea>
                        @error('catatan') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2"></i> Simpan Pengembalian
                        </button>
                        <a href="{{ route('petugas.pengembalians.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function updatePeminjamanInfo() {
    const select = document.getElementById('peminjaman_id');
    const option = select.options[select.selectedIndex];
    const jumlah = option.dataset.jumlah;
    const info = document.getElementById('peminjamanInfo');
    
    if(jumlah) {
        info.innerHTML = `Jumlah yang dipinjam: <strong>${jumlah} unit</strong>`;
        info.classList.remove('d-none');
        document.getElementById('jumlah_dikembalikan').max = jumlah;
    } else {
        info.classList.add('d-none');
    }
}
</script>
@endsection
