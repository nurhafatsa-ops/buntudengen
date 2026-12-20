@extends('layouts.app')
@section('title', 'Form Akun')

@section('content')
    <div class="head">
        <div>
            <h1>{{ $user->exists ? 'Edit' : 'Tambah' }} Akun</h1>
            <p>{{ $user->exists ? 'Kosongkan password jika tidak ingin mengubahnya' : 'Buat akun baru untuk petugas atau admin' }}</p>
        </div>
    </div>

    <div class="card" style="max-width:560px">
        <form method="POST" action="{{ $user->exists ? '/admin/pengguna/'.$user->id : '/admin/pengguna' }}">
            @csrf
            @if ($user->exists) @method('PUT') @endif

            <label>Nama</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}">
            @error('name') <div class="err">{{ $message }}</div> @enderror

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}">
            @error('email') <div class="err">{{ $message }}</div> @enderror

            <label>Password</label>
            <input type="password" name="password" placeholder="{{ $user->exists ? 'Kosongkan jika tidak diubah' : 'Minimal 6 karakter' }}">
            @error('password') <div class="err">{{ $message }}</div> @enderror

            <label>Peran</label>
            <select name="role">
                @foreach (['petugas', 'admin'] as $r)
                    <option value="{{ $r }}" @selected(old('role', $user->role) === $r)>{{ ucfirst($r) }}</option>
                @endforeach
            </select>
            @error('role') <div class="err">{{ $message }}</div> @enderror

            <div style="margin-top:22px; display:flex; gap:10px">
                <button class="btn" type="submit">Simpan</button>
                <a class="btn garis" href="/admin/pengguna">Batal</a>
            </div>
        </form>
    </div>
@endsection