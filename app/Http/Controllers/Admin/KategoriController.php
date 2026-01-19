<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    use LogsActivity;

    public function index()
    {
        $kategoris = Kategori::paginate(10);
        return view('admin.kategoris.index', compact('kategoris'));
    }

    public function create()
    {
        return view('admin.kategoris.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|unique:kategoris',
            'deskripsi' => 'nullable|string',
        ]);

        $kategori = Kategori::create($request->all());

        $this->logActivity('create', 'Kategori', $kategori->id, "Buat kategori: {$kategori->nama}");

        return redirect()->route('admin.kategoris.index')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategoris.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'nama' => 'required|string|unique:kategoris,nama,' . $kategori->id,
            'deskripsi' => 'nullable|string',
        ]);

        $kategori->update($request->all());

        $this->logActivity('update', 'Kategori', $kategori->id, "Update kategori: {$kategori->nama}");

        return redirect()->route('admin.kategoris.index')->with('success', 'Kategori berhasil diubah');
    }

    public function destroy(Kategori $kategori)
    {
        $kategori->delete();
        $this->logActivity('delete', 'Kategori', $kategori->id, "Hapus kategori: {$kategori->nama}");

        return redirect()->route('admin.kategoris.index')->with('success', 'Kategori berhasil dihapus');
    }
}
