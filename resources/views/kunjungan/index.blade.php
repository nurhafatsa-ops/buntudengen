@extends('layouts.app')
@section('title', 'Data Kunjungan')

@section('content')
    <div class="head">
        <div>
            <h1>Data Kunjungan</h1>
            <p>Catatan kunjungan wisatawan harian</p>
        </div>
        <a class="btn" href="/kunjungan/create">+ Tambah Kunjungan</a>
    </div>

    <div class="card mb">
        <form class="filter" method="GET" action="/kunjungan">
            <input type="text" name="q" placeholder="Cari asal daerah..." value="{{ request('q') }}">
            <input type="date" name="dari" value="{{ request('dari') }}">
            <span style="color:var(--mut)">s/d</span>
            <input type="date" name="sampai" value="{{ request('sampai') }}">
            <button class="btn" type="submit">Filter</button>
            <a class="btn garis" href="/kunjungan">Reset</a>
        </form>
    </div>

    <div class="card">
        <div class="tabel">
            <table>
                <tr>
                    <th>Tanggal</th><th>Jenis Tiket</th><th>Jumlah</th><th>Asal Daerah</th><th>Petugas</th>
                    @if (auth()->user()->role === 'admin') <th>Aksi</th> @endif
                </tr>
                @forelse ($kunjungans as $k)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($k->tanggal)->format('d M Y') }}</td>
                        <td><span class="badge b-info">{{ $k->jenisTiket->nama }}</span></td>
                        <td><b>{{ $k->jumlah_pengunjung }}</b></td>
                        <td>{{ $k->asal_daerah }}</td>
                        <td>{{ $k->user->name }}</td>
                        @if (auth()->user()->role === 'admin')
                        <td>
                            <div class="aksi">
                                <a class="btn kecil" href="/kunjungan/{{ $k->id }}/edit">Edit</a>
                                <form method="POST" action="/kunjungan/{{ $k->id }}" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn kecil merah">Hapus</button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; padding:30px; color:var(--mut)">Belum ada data.</td></tr>
                @endforelse
            </table>
        </div>
        <div style="margin-top:18px">{{ $kunjungans->links() }}</div>
    </div>
@endsection