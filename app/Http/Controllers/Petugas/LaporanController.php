<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        return view('petugas.laporan.index');
    }

    public function peminjaman(Request $request)
    {
        $query = Peminjaman::with('user', 'alat');

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_peminjaman', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_peminjaman', '<=', $request->end_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $peminjamans = $query->latest()->paginate(15);

        return view('petugas.laporan.peminjaman', compact('peminjamans'));
    }

    public function pengembalian(Request $request)
    {
        $query = Pengembalian::with('peminjaman', 'peminjaman.user', 'peminjaman.alat');

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_pengembalian', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_pengembalian', '<=', $request->end_date);
        }

        $pengembalians = $query->latest()->paginate(15);

        return view('petugas.laporan.pengembalian', compact('pengembalians'));
    }

    public function cetakPeminjaman(Request $request)
    {
        $query = Peminjaman::with('user', 'alat');

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_peminjaman', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_peminjaman', '<=', $request->end_date);
        }

        $peminjamans = $query->latest()->get();

        return view('petugas.laporan.cetak-peminjaman', compact('peminjamans'));
    }

    public function cetakPengembalian(Request $request)
    {
        $query = Pengembalian::with('peminjaman', 'peminjaman.user', 'peminjaman.alat');

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_pengembalian', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_pengembalian', '<=', $request->end_date);
        }

        $pengembalians = $query->latest()->get();

        return view('petugas.laporan.cetak-pengembalian', compact('pengembalians'));
    }
}
