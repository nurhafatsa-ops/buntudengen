@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
    <div class="head">
        <div>
            <h1>Laporan Kunjungan</h1>
            <p>Rekapitulasi periode {{ \Carbon\Carbon::parse($dari)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d M Y') }}</p>
        </div>
        <div class="aksi">
            <a class="btn merah" href="/laporan/pdf?dari={{ $dari }}&sampai={{ $sampai }}">Cetak PDF</a>
            <a class="btn" style="background:#16a34a" href="/laporan/excel?dari={{ $dari }}&sampai={{ $sampai }}">Ekspor Excel</a>
        </div>
    </div>

    <div class="card mb">
        <form class="filter" method="GET" action="/laporan">
            <input type="date" name="dari" value="{{ $dari }}">
            <span style="color:var(--mut)">s/d</span>
            <input type="date" name="sampai" value="{{ $sampai }}">
            <button class="btn" type="submit">Tampilkan</button>
        </form>
    </div>

    <div class="card mb stat">
        <div class="ic c-biru"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div>
        <div><small>Total Pengunjung pada Periode</small><div class="angka">{{ number_format($total, 0, ',', '.') }}</div></div>
    </div>

    <div class="grid g2 mb">
        <div class="card">
            <h3>Rekap per Hari</h3>
            <div class="tabel"><table>
                <tr><th>Tanggal</th><th>Pengunjung</th></tr>
                @forelse ($perHari as $r)
                    <tr><td>{{ \Carbon\Carbon::parse($r->tanggal)->format('d M Y') }}</td><td><b>{{ $r->total }}</b></td></tr>
                @empty <tr><td colspan="2">Tidak ada data.</td></tr> @endforelse
            </table></div>
        </div>
        <div class="card">
            <h3>Rekap per Bulan</h3>
            <div class="tabel"><table>
                <tr><th>Bulan</th><th>Pengunjung</th></tr>
                @forelse ($perBulan as $r)
                    <tr><td>{{ \Carbon\Carbon::createFromFormat('Y-m', $r->bulan)->translatedFormat('F Y') }}</td><td><b>{{ $r->total }}</b></td></tr>
                @empty <tr><td colspan="2">Tidak ada data.</td></tr> @endforelse
            </table></div>
        </div>
    </div>

    <div class="grid g2">
        <div class="card">
            <h3>Rekap per Asal Daerah</h3>
            <div class="tabel"><table>
                <tr><th>Asal Daerah</th><th>Pengunjung</th></tr>
                @forelse ($perAsal as $r) <tr><td>{{ $r->asal_daerah }}</td><td><b>{{ $r->total }}</b></td></tr>
                @empty <tr><td colspan="2">Tidak ada data.</td></tr> @endforelse
            </table></div>
        </div>
        <div class="card">
            <h3>Rekap per Jenis Tiket</h3>
            <div class="tabel"><table>
                <tr><th>Jenis Tiket</th><th>Pengunjung</th></tr>
                @forelse ($perTiket as $r) <tr><td>{{ $r->nama }}</td><td><b>{{ $r->total }}</b></td></tr>
                @empty <tr><td colspan="2">Tidak ada data.</td></tr> @endforelse
            </table></div>
        </div>
    </div>
@endsection