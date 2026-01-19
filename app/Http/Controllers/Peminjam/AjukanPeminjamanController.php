<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AjukanPeminjamanController extends Controller
{
    use LogsActivity;

    public function index()
    {
        $user = Auth::user();
        $peminjamans = $user->peminjaman()->with('alat')->latest()->paginate(10);

        return view('peminjam.peminjamans.index', compact('peminjamans'));
    }

    public function create(Alat $alat)
    {
        return view('peminjam.peminjamans.create', compact('alat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alat_id' => 'required|exists:alats,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pengembalian_rencana' => 'required|date|after_or_equal:today',
        ]);

        $alat = Alat::findOrFail($request->alat_id);

        // Validasi ketersediaan
        if ($request->jumlah > $alat->jumlah_tersedia) {
            return back()->with('error', 'Stok tidak cukup. Tersedia: ' . $alat->jumlah_tersedia);
        }

        $peminjaman = Peminjaman::create([
            'user_id' => Auth::id(),
            'alat_id' => $request->alat_id,
            'tanggal_peminjaman' => now()->toDateString(),
            'tanggal_pengembalian_rencana' => $request->tanggal_pengembalian_rencana,
            'jumlah' => $request->jumlah,
            'status' => 'pending',
        ]);

        $this->logActivity('create', 'Peminjaman', $peminjaman->id, "Ajukan peminjaman alat: {$alat->nama}");

        return redirect()->route('peminjam.peminjamans.index')->with('success', 'Pengajuan peminjaman berhasil dikirim. Menunggu persetujuan dari petugas.');
    }

    public function show(Peminjaman $peminjaman)
    {
        // Pastikan user hanya bisa melihat peminjaman miliknya
        if ($peminjaman->user_id !== Auth::id()) {
            abort(403);
        }

        return view('peminjam.peminjamans.show', compact('peminjaman'));
    }

    public function destroy(Peminjaman $peminjaman)
    {
        // Hanya bisa membatalkan jika masih pending
        if ($peminjaman->user_id !== Auth::id() || $peminjaman->status !== 'pending') {
            return back()->with('error', 'Tidak bisa membatalkan peminjaman ini');
        }

        $peminjaman->delete();
        $this->logActivity('delete', 'Peminjaman', $peminjaman->id);

        return back()->with('success', 'Pengajuan peminjaman berhasil dibatalkan');
    }
}
