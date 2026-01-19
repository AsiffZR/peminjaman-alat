<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    use LogsActivity;

    public function index()
    {
        $users = User::paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,petugas,peminjam',
            'no_identitas' => 'required',
            'alamat' => 'required',
            'no_telp' => 'required',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'no_identitas' => $request->no_identitas,
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
        ]);

        $this->logActivity('create', 'User', $user->id, "Membuat user baru: {$user->name}");

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,petugas,peminjam',
            'no_identitas' => 'required',
            'alamat' => 'required',
            'no_telp' => 'required',
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6']);
            $user->password = Hash::make($request->password);
        }

        $user->update($request->only('name', 'email', 'role', 'no_identitas', 'alamat', 'no_telp'));

        $this->logActivity('update', 'User', $user->id, "Update user: {$user->name}");

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diubah');
    }

    public function destroy(User $user)
    {
        $user->delete();
        $this->logActivity('delete', 'User', $user->id, "Hapus user: {$user->name}");

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus');
    }
}
