<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Alat;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    use LogsActivity;

    public function index()
    {
        $peminjamans = Peminjaman::with('user', 'alat')->paginate(15);
        return view('petugas.peminjamans.index', compact('peminjamans'));
    }

    public function show(Peminjaman $peminjaman)
    {
        return view('petugas.peminjamans.show', compact('peminjaman'));
    }

    public function approve(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'pending') {
            return back()->with('error', 'Peminjaman tidak bisa disetujui');
        }

        // Update status
        $peminjaman->update([
            'status' => 'disetujui',
            'disetujui_oleh' => Auth::id(),
            'disetujui_at' => now(),
        ]);

        // Update jumlah tersedia
        $alat = $peminjaman->alat;
        $alat->jumlah_tersedia -= $peminjaman->jumlah;
        $alat->save();

        $this->logActivity('approve', 'Peminjaman', $peminjaman->id, "Setujui peminjaman {$peminjaman->user->name}");

        return back()->with('success', 'Peminjaman berhasil disetujui');
    }

    public function reject(Request $request, Peminjaman $peminjaman)
    {
        $request->validate(['keterangan' => 'required|string']);

        $peminjaman->update([
            'status' => 'ditolak',
            'keterangan' => $request->keterangan,
            'disetujui_oleh' => Auth::id(),
            'disetujui_at' => now(),
        ]);

        $this->logActivity('reject', 'Peminjaman', $peminjaman->id, "Tolak peminjaman {$peminjaman->user->name}");

        return back()->with('success', 'Peminjaman berhasil ditolak');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'disetujui') {
            // Kembalikan kuota
            $alat = $peminjaman->alat;
            $alat->jumlah_tersedia += $peminjaman->jumlah;
            $alat->save();
        }

        $peminjaman->delete();
        $this->logActivity('delete', 'Peminjaman', $peminjaman->id);

        return back()->with('success', 'Peminjaman berhasil dihapus');
    }
}
