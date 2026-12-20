<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function index()
    {
        $users = User::orderBy('role')->orderBy('name')->get();
        return view('admin.pengguna.index', compact('users'));
    }

    public function create()
    {
        return view('admin.pengguna.form', ['user' => new User()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,petugas',
        ]);

        User::create($data);
        return redirect('/admin/pengguna')->with('sukses', 'Akun berhasil ditambahkan.');
    }

    public function edit(User $pengguna)
    {
        return view('admin.pengguna.form', ['user' => $pengguna]);
    }

    public function update(Request $request, User $pengguna)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($pengguna->id)],
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:admin,petugas',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $pengguna->update($data);
        return redirect('/admin/pengguna')->with('sukses', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $pengguna)
    {
        if ($pengguna->id === auth()->id()) {
            return back()->with('sukses', 'Akun yang sedang dipakai tidak bisa dihapus.');
        }

        if ($pengguna->kunjungans()->exists()) {
            return back()->with('sukses', 'Akun ini punya data kunjungan, jadi tidak bisa dihapus.');
        }

        $pengguna->delete();
        return back()->with('sukses', 'Akun dihapus.');
    }
}