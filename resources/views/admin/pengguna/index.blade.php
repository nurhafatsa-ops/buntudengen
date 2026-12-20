@extends('layouts.app')
@section('title', 'Kelola Pengguna')

@section('content')
    <div class="head">
        <div>
            <h1>Kelola Pengguna</h1>
            <p>Akun admin dan petugas yang bisa masuk ke sistem</p>
        </div>
        <a class="btn" href="/admin/pengguna/create">+ Tambah Akun</a>
    </div>

    <div class="card">
        <div class="tabel">
            <table>
                <tr><th>Nama</th><th>Email</th><th>Peran</th><th>Aksi</th></tr>
                @foreach ($users as $u)
                    <tr>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px">
                                <div class="avatar" style="width:34px;height:34px">{{ strtoupper(substr($u->name, 0, 1)) }}</div>
                                <b>{{ $u->name }}</b>
                            </div>
                        </td>
                        <td>{{ $u->email }}</td>
                        <td><span class="badge {{ $u->role === 'admin' ? 'b-info' : 'b-menunggu' }}">{{ ucfirst($u->role) }}</span></td>
                        <td>
                            <div class="aksi">
                                <a class="btn kecil" href="/admin/pengguna/{{ $u->id }}/edit">Edit</a>
                                <form method="POST" action="/admin/pengguna/{{ $u->id }}" onsubmit="return confirm('Hapus akun ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn kecil merah">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
    </div>
@endsection