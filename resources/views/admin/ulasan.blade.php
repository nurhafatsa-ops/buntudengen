@extends('layouts.app')
@section('title', 'Moderasi Ulasan')

@section('content')
    <div class="head">
        <div>
            <h1>Moderasi Ulasan</h1>
            <p>Setujui atau tolak ulasan sebelum tampil di halaman publik</p>
        </div>
        <form class="filter" method="GET" action="/admin/ulasan">
            <select name="status" onchange="this.form.submit()">
                <option value="">Semua status</option>
                @foreach (['menunggu', 'disetujui', 'ditolak'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="card">
        <div class="tabel">
            <table>
                <tr><th>Pengunjung</th><th>Rating</th><th>Komentar</th><th>Status</th><th>Aksi</th></tr>
                @forelse ($ulasans as $u)
                    <tr>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px">
                                <div class="avatar" style="width:34px;height:34px">{{ strtoupper(substr($u->nama, 0, 1)) }}</div>
                                <div><b>{{ $u->nama }}</b><br><small style="color:var(--mut)">{{ $u->created_at->format('d M Y') }}</small></div>
                            </div>
                        </td>
                        <td><span class="bintang">{{ str_repeat('★', $u->rating) }}</span></td>
                        <td style="max-width:320px">{{ $u->komentar }}</td>
                        <td><span class="badge b-{{ $u->status }}">{{ ucfirst($u->status) }}</span></td>
                        <td>
                            <div class="aksi">
                                <form method="POST" action="/admin/ulasan/{{ $u->id }}">@csrf @method('PUT')
                                    <input type="hidden" name="status" value="disetujui"><button class="btn kecil">Setujui</button></form>
                                <form method="POST" action="/admin/ulasan/{{ $u->id }}">@csrf @method('PUT')
                                    <input type="hidden" name="status" value="ditolak"><button class="btn kecil abu">Tolak</button></form>
                                <form method="POST" action="/admin/ulasan/{{ $u->id }}" onsubmit="return confirm('Hapus ulasan ini?')">@csrf @method('DELETE')
                                    <button class="btn kecil merah">Hapus</button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center; padding:30px; color:var(--mut)">Belum ada ulasan.</td></tr>
                @endforelse
            </table>
        </div>
        <div style="margin-top:18px">{{ $ulasans->links() }}</div>
    </div>
@endsection