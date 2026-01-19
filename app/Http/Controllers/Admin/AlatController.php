<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Kategori;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    use LogsActivity;

    public function index()
    {
        $alats = Alat::with('kategori')->paginate(10);
        return view('admin.alats.index', compact('alats'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.alats.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'jumlah' => 'required|integer|min:1',
            'kondisi' => 'required|in:baik,rusak,sedang_diperbaiki',
            'deskripsi' => 'nullable|string',
            'lokasi' => 'nullable|string',
        ]);

        $request->merge(['jumlah_tersedia' => $request->jumlah]);
        $alat = Alat::create($request->all());

        $this->logActivity('create', 'Alat', $alat->id, "Buat alat: {$alat->nama}");

        return redirect()->route('admin.alats.index')->with('success', 'Alat berhasil ditambahkan');
    }

    public function edit(Alat $alat)
    {
        $kategoris = Kategori::all();
        return view('admin.alats.edit', compact('alat', 'kategoris'));
    }

    public function update(Request $request, Alat $alat)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'jumlah' => 'required|integer|min:1',
            'kondisi' => 'required|in:baik,rusak,sedang_diperbaiki',
            'deskripsi' => 'nullable|string',
            'lokasi' => 'nullable|string',
        ]);

        $alat->update($request->all());

        $this->logActivity('update', 'Alat', $alat->id, "Update alat: {$alat->nama}");

        return redirect()->route('admin.alats.index')->with('success', 'Alat berhasil diubah');
    }

    public function destroy(Alat $alat)
    {
        $alat->delete();
        $this->logActivity('delete', 'Alat', $alat->id, "Hapus alat: {$alat->nama}");

        return redirect()->route('admin.alats.index')->with('success', 'Alat berhasil dihapus');
    }
}
