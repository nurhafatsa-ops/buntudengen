@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<style>
    .banner { background:linear-gradient(120deg,#1e3a8a,#2563eb 60%,#38bdf8); color:#fff; border-radius:18px; padding:28px 32px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; margin-bottom:20px; position:relative; overflow:hidden; }
    .banner::after { content:''; position:absolute; right:-60px; top:-60px; width:240px; height:240px; border-radius:50%; background:rgba(255,255,255,.1); }
    .banner h1 { color:#fff; margin:0 0 6px; font-size:26px; }
    .banner p { margin:0; color:#dbeafe; }
    .banner .btn { background:#fff; color:#1e3a8a; position:relative; z-index:1; font-weight:600; }
    .tren { font-size:12px; font-weight:600; padding:2px 8px; border-radius:999px; display:inline-block; margin-top:4px; }
    .naik { background:#dcfce7; color:#166534; } .turun { background:#fee2e2; color:#991b1b; } .datar { background:#f1f5f9; color:#64748b; }
    .stat { transition:.2s; } .stat:hover { transform:translateY(-3px); box-shadow:0 12px 28px rgba(15,23,42,.1); }
    .tab { display:flex; gap:6px; }
    .tab a { padding:5px 12px; border-radius:999px; font-size:13px; text-decoration:none; color:var(--mut); background:#f1f5f9; }
    .tab a.on { background:var(--p); color:#fff; }
    .rank { margin-bottom:14px; }
    .rank .baris { display:flex; justify-content:space-between; font-size:14px; margin-bottom:5px; }
    .bar { height:9px; background:#e2e8f0; border-radius:99px; overflow:hidden; }
    .bar i { display:block; height:100%; border-radius:99px; background:linear-gradient(90deg,#2563eb,#38bdf8); }
    .sorot { display:flex; gap:12px; flex-wrap:wrap; margin-top:14px; }
    .sorot div { flex:1; min-width:120px; background:#f8fafc; border-radius:12px; padding:12px 14px; font-size:13px; color:var(--mut); }
    .sorot b { display:block; font-size:18px; color:var(--pd); }
</style>

<div class="banner">
    <div>
        <h1>Selamat datang, {{ auth()->user()->name }}!</h1>
        <p>{{ now()->translatedFormat('l, d F Y') }} &middot; Rekap kunjungan Wisata Buntu Dengen Kambo</p>
    </div>
    <a class="btn" href="/kunjungan/create">+ Catat Kunjungan</a>
</div>

@php
    $badge = fn ($t) => $t === null ? ['datar', 'Belum ada pembanding'] : ($t > 0 ? ['naik', '▲ '.$t.'%'] : ($t < 0 ? ['turun', '▼ '.abs($t).'%'] : ['datar', 'Sama']));
    [$ch, $ct] = $badge($trenHari);
    [$bh, $bt] = $badge($trenBulan);
@endphp

<div class="grid g4 mb">
    <div class="card stat">
        <div class="ic c-biru"><svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
        <div><small>Total Pengunjung</small><div class="angka">{{ number_format($total, 0, ',', '.') }}</div><span class="tren datar">Semua waktu</span></div>
    </div>
    <div class="card stat">
        <div class="ic c-hijau"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></div>
        <div><small>Hari Ini</small><div class="angka">{{ number_format($hariIni, 0, ',', '.') }}</div><span class="tren {{ $ch }}">{{ $ct }} vs kemarin</span></div>
    </div>
    <div class="card stat">
        <div class="ic c-ungu"><svg viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/></svg></div>
        <div><small>Bulan Ini</small><div class="angka">{{ number_format($bulanIni, 0, ',', '.') }}</div><span class="tren {{ $bh }}">{{ $bt }} vs bulan lalu</span></div>
    </div>
    <div class="card stat">
        <div class="ic c-oranye"><svg viewBox="0 0 24 24"><path d="M12 20V10M18 20V4M6 20v-4"/></svg></div>
        <div><small>Rata-rata per Hari</small><div class="angka">{{ number_format($rataRata, 0, ',', '.') }}</div><span class="tren datar">orang / hari</span></div>
    </div>
</div>

<div class="grid g21 mb">
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px">
            <h3 style="margin:0">Grafik Kunjungan Harian</h3>
            <div class="tab">
                @foreach ([7, 14, 30] as $h)
                    <a class="{{ $hari === $h ? 'on' : '' }}" href="/dashboard?hari={{ $h }}">{{ $h }} Hari</a>
                @endforeach
            </div>
        </div>
        <canvas id="chartHari" height="120" style="margin-top:14px"></canvas>
        <div class="sorot">
            <div>Hari tersibuk<b>{{ $hariTersibuk ? \Carbon\Carbon::parse($hariTersibuk)->format('d M Y') : '-' }}</b></div>
            <div>Pengunjung saat itu<b>{{ number_format($angkaTersibuk, 0, ',', '.') }}</b></div>
        </div>
    </div>
    <div class="card">
        <h3>Asal Pengunjung</h3>
        <canvas id="chartAsal"></canvas>
    </div>
</div>

<div class="grid g2 mb">
    <div class="card">
        <h3>Kunjungan 6 Bulan Terakhir</h3>
        <canvas id="chartBulan" height="150"></canvas>
    </div>
    <div class="card">
        <h3>Peringkat Asal Daerah</h3>
        @php $maks = $perAsal->max() ?: 1; @endphp
        @forelse ($perAsal->take(5) as $nama => $jml)
            <div class="rank">
                <div class="baris"><span>{{ $loop->iteration }}. {{ $nama }}</span><b>{{ number_format($jml, 0, ',', '.') }}</b></div>
                <div class="bar"><i style="width:{{ round($jml / $maks * 100) }}%"></i></div>
            </div>
        @empty
            <p style="color:var(--mut)">Belum ada data.</p>
        @endforelse

        <h3 style="margin-top:22px">Per Jenis Tiket</h3>
        @php $maksT = $perTiket->max() ?: 1; @endphp
        @foreach ($perTiket as $nama => $jml)
            <div class="rank">
                <div class="baris"><span>{{ $nama }}</span><b>{{ number_format($jml, 0, ',', '.') }}</b></div>
                <div class="bar"><i style="width:{{ round($jml / $maksT * 100) }}%; background:linear-gradient(90deg,#f59e0b,#fbbf24)"></i></div>
            </div>
        @endforeach
    </div>
</div>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center">
        <h3 style="margin:0">Kunjungan Terbaru</h3>
        <a class="btn garis kecil" href="/kunjungan">Lihat semua</a>
    </div>
    <div class="tabel" style="margin-top:10px">
        <table>
            <tr><th>Tanggal</th><th>Jenis Tiket</th><th>Jumlah</th><th>Asal Daerah</th><th>Petugas</th></tr>
            @forelse ($terbaru as $k)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($k->tanggal)->format('d M Y') }}</td>
                    <td><span class="badge b-info">{{ $k->jenisTiket->nama }}</span></td>
                    <td><b>{{ $k->jumlah_pengunjung }}</b></td>
                    <td>{{ $k->asal_daerah }}</td>
                    <td>{{ $k->user->name }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center; color:var(--mut)">Belum ada data.</td></tr>
            @endforelse
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    Chart.defaults.font.family = "'Segoe UI', sans-serif";
    Chart.defaults.color = '#64748b';

    const ctx = document.getElementById('chartHari').getContext('2d');
    const grad = ctx.createLinearGradient(0, 0, 0, 300);
    grad.addColorStop(0, 'rgba(37,99,235,.35)');
    grad.addColorStop(1, 'rgba(37,99,235,0)');

    new Chart(ctx, {
        type: 'line',
        data: { labels: @json($labelHari),
            datasets: [{ label: 'Pengunjung', data: @json($dataHari), borderColor: '#2563eb', backgroundColor: grad,
                fill: true, tension: .4, pointRadius: {{ $hari > 14 ? 0 : 3 }}, pointBackgroundColor: '#2563eb', borderWidth: 3 }] },
        options: { plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { color: '#f1f5f9' } }, x: { grid: { display: false }, ticks: { maxTicksLimit: 8 } } } }
    });

    new Chart(document.getElementById('chartAsal'), {
        type: 'doughnut',
        data: { labels: @json($perAsal->keys()->values()),
            datasets: [{ data: @json($perAsal->values()), borderWidth: 3, borderColor: '#fff',
                backgroundColor: ['#2563eb', '#f59e0b', '#22c55e', '#a855f7', '#ef4444', '#06b6d4'] }] },
        options: { cutout: '68%', plugins: { legend: { position: 'bottom' } } }
    });

    new Chart(document.getElementById('chartBulan'), {
        type: 'bar',
        data: { labels: @json($labelBulan),
            datasets: [{ label: 'Pengunjung', data: @json($dataBulan), backgroundColor: '#3b82f6', borderRadius: 8, maxBarThickness: 38 }] },
        options: { plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { color: '#f1f5f9' } }, x: { grid: { display: false } } } }
    });
</script>
@endpush