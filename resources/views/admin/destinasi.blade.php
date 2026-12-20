@extends('layouts.app')
@section('title', 'Kelola Destinasi')

@section('content')
    <h1>Kelola Informasi Destinasi</h1>

    {{-- Informasi umum --}}
    <div class="box" style="margin-bottom:20px">
        <h3>Informasi Umum</h3>
        <form method="POST" action="/admin/destinasi">
            @csrf @method('PUT')

            <label>Nama Destinasi</label>
            <input type="text" name="nama" value="{{ old('nama', $d->nama) }}">
            @error('nama') <div class="err">{{ $message }}</div> @enderror

            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4" style="width:100%; padding:9px; margin-top:4px">{{ old('deskripsi', $d->deskripsi) }}</textarea>

            <label>Alamat</label>
            <input type="text" name="alamat" value="{{ old('alamat', $d->alamat) }}">
            @error('alamat') <div class="err">{{ $message }}</div> @enderror

            <label>Jam Operasional</label>
            <input type="text" name="jam_operasional" value="{{ old('jam_operasional', $d->jam_operasional) }}">

            <div style="margin-top:16px"><button class="btn" type="submit">Simpan</button></div>
        </form>
    </div>

    {{-- Fasilitas --}}
    <div class="box" style="margin-bottom:20px">
        <h3>Fasilitas</h3>
        <div class="tabel">
            <table>
                @forelse ($d->fasilitas as $f)
                    <tr>
                        <td>{{ $f->nama }}</td>
                        <td style="width:90px">
                            <form method="POST" action="/admin/fasilitas/{{ $f->id }}" onsubmit="return confirm('Hapus fasilitas ini?')">
                                @csrf @method('DELETE')
                                <button class="btn merah">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td>Belum ada fasilitas.</td></tr>
                @endforelse
            </table>
        </div>
        <form method="POST" action="/admin/fasilitas" style="display:flex; gap:8px; margin-top:12px">
            @csrf
            <input type="text" name="nama" placeholder="Nama fasilitas baru" style="margin-top:0">
            <button class="btn" type="submit">Tambah</button>
        </form>
        @error('nama') <div class="err">{{ $message }}</div> @enderror
    </div>

    {{-- Jenis tiket --}}
    <div class="box">
        <h3>Jenis Tiket dan Harga</h3>
        <div class="tabel">
            <table>
                <tr><th>Nama</th><th>Harga (Rp)</th><th>Aksi</th></tr>
                @forelse ($d->jenisTikets as $t)
                    <tr>
                        <form method="POST" action="/admin/tiket/{{ $t->id }}">
                            @csrf @method('PUT')
                            <td><input type="text" name="nama" value="{{ $t->nama }}" style="margin-top:0"></td>
                            <td><input type="number" name="harga" value="{{ $t->harga }}" style="margin-top:0"></td>
                            <td style="white-space:nowrap">
                                <button class="btn" type="submit">Ubah</button>
                        </form>
                        <form method="POST" action="/admin/tiket/{{ $t->id }}" style="display:inline" onsubmit="return confirm('Hapus tiket ini? Data kunjungan terkait ikut terhapus.')">
                            @csrf @method('DELETE')
                            <button class="btn merah">Hapus</button>
                        </form>
                            </td>
                    </tr>
                @empty
                    <tr><td colspan="3">Belum ada jenis tiket.</td></tr>
                @endforelse
            </table>
        </div>

        <form method="POST" action="/admin/tiket" style="display:flex; gap:8px; margin-top:12px; flex-wrap:wrap">
            @csrf
            <input type="text" name="nama" placeholder="Nama tiket baru" style="margin-top:0; flex:2">
            <input type="number" name="harga" placeholder="Harga" style="margin-top:0; flex:1">
            <button class="btn" type="submit">Tambah</button>
        </form>
    </div>
@endsection