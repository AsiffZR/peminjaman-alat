<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengembalianController extends Controller
{
    use LogsActivity;

    public function index()
    {
        $pengembalians = Pengembalian::with('peminjaman', 'peminjaman.user', 'peminjaman.alat')->paginate(15);
        return view('petugas.pengembalians.index', compact('pengembalians'));
    }

    public function create()
    {
        // Ambil peminjaman yang masih aktif dan belum dikembalikan
        $peminjamans = Peminjaman::where('status', 'disetujui')
            ->doesntHave('pengembalian')
            ->with('user', 'alat')
            ->get();

        return view('petugas.pengembalians.create', compact('peminjamans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'peminjaman_id' => 'required|exists:peminjamen,id',
            'jumlah_dikembalikan' => 'required|integer|min:1',
            'kondisi_alat' => 'required|in:baik,rusak',
            'catatan' => 'nullable|string',
            'denda' => 'nullable|numeric|min:0',
        ]);

        $peminjaman = Peminjaman::findOrFail($request->peminjaman_id);

        // Validasi jumlah yang dikembalikan
        if ($request->jumlah_dikembalikan > $peminjaman->jumlah) {
            return back()->with('error', 'Jumlah dikembalikan tidak boleh lebih dari jumlah peminjaman');
        }

        $pengembalian = Pengembalian::create([
            'peminjaman_id' => $peminjaman->id,
            'tanggal_pengembalian' => $request->tanggal_pengembalian ?? now()->toDateString(),
            'jumlah_dikembalikan' => $request->jumlah_dikembalikan,
            'kondisi_alat' => $request->kondisi_alat,
            'catatan' => $request->catatan,
            'denda' => $request->denda ?? 0,
            'diterima_oleh' => Auth::id(),
        ]);

        // Update status peminjaman
        $peminjaman->update([
            'status' => 'dikembalikan',
            'tanggal_pengembalian_aktual' => $request->tanggal_pengembalian ?? now()->toDateString(),
        ]);

        // Update jumlah tersedia
        $alat = $peminjaman->alat;
        $alat->jumlah_tersedia += $request->jumlah_dikembalikan;
        if ($request->kondisi_alat === 'rusak') {
            $alat->kondisi = 'rusak';
        }
        $alat->save();

        $this->logActivity('create', 'Pengembalian', $pengembalian->id, "Terima pengembalian dari {$peminjaman->user->name}");

        return redirect()->route('petugas.pengembalians.index')->with('success', 'Pengembalian berhasil dicatat');
    }

    public function show(Pengembalian $pengembalian)
    {
        return view('petugas.pengembalians.show', compact('pengembalian'));
    }
}
