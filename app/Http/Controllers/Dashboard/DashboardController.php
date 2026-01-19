<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        $totalUsers = User::count();
        $totalAlat = Alat::sum('jumlah');
        $peminjamanPending = Peminjaman::where('status', 'pending')->count();
        $alatTersedia = Alat::sum('jumlah_tersedia');

        return view('dashboard.admin', compact('totalUsers', 'totalAlat', 'peminjamanPending', 'alatTersedia'));
    }

    public function petugasDashboard()
    {
        $peminjamanPending = Peminjaman::where('status', 'pending')->count();
        $peminjamanDisetujui = Peminjaman::where('status', 'disetujui')->count();
        $pengembalianTertunda = Peminjaman::where('status', 'disetujui')
            ->where('tanggal_pengembalian_rencana', '<', now()->toDateString())
            ->count();
        $recentPeminjaman = Peminjaman::with('user', 'alat')->latest()->limit(5)->get();

        return view('dashboard.petugas', compact('peminjamanPending', 'peminjamanDisetujui', 'pengembalianTertunda', 'recentPeminjaman'));
    }

    public function peminjamDashboard()
    {
        $user = Auth::user();
        $peminjamanAktif = $user->peminjaman()->where('status', 'disetujui')->get();
        $peminjamanPending = $user->peminjaman()->where('status', 'pending')->get();
        $peminjamanSelesai = $user->peminjaman()->where('status', 'dikembalikan')->count();

        return view('dashboard.peminjam', compact('peminjamanAktif', 'peminjamanPending', 'peminjamanSelesai'));
    }
}
