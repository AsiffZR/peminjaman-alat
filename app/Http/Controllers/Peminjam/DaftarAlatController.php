<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Http\Request;

class DaftarAlatController extends Controller
{
    public function index(Request $request)
    {
        $query = Alat::with('kategori');

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama', 'like', "%$search%")
                  ->orWhere('deskripsi', 'like', "%$search%");
        }

        $alats = $query->where('jumlah_tersedia', '>', 0)->paginate(12);
        $kategoris = Kategori::all();

        return view('peminjam.alats.index', compact('alats', 'kategoris'));
    }

    public function show(Alat $alat)
    {
        return view('peminjam.alats.show', compact('alat'));
    }
}
