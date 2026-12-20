<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
        h2, h4 { margin: 0; text-align: center; }
        .kop { border-bottom: 2px solid #1e3a8a; padding-bottom: 8px; margin-bottom: 14px; }
        h3 { margin: 18px 0 6px; color: #1e3a8a; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 5px 8px; text-align: left; }
        th { background: #dbeafe; }
    </style>
</head>
<body>
    <div class="kop">
        <h2>LAPORAN REKAP KUNJUNGAN</h2>
        <h4>Wisata Buntu Dengen Kambo, Kota Palopo</h4>
        <h4>Periode {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}</h4>
    </div>

    <p><b>Total pengunjung:</b> {{ number_format($total, 0, ',', '.') }} orang</p>

    <h3>Rekap per Hari</h3>
    <table><tr><th>Tanggal</th><th>Pengunjung</th></tr>
        @foreach ($perHari as $r)<tr><td>{{ \Carbon\Carbon::parse($r->tanggal)->format('d/m/Y') }}</td><td>{{ $r->total }}</td></tr>@endforeach
    </table>

    <h3>Rekap per Bulan</h3>
    <table><tr><th>Bulan</th><th>Pengunjung</th></tr>
        @foreach ($perBulan as $r)<tr><td>{{ $r->bulan }}</td><td>{{ $r->total }}</td></tr>@endforeach
    </table>

    <h3>Rekap per Asal Daerah</h3>
    <table><tr><th>Asal Daerah</th><th>Pengunjung</th></tr>
        @foreach ($perAsal as $r)<tr><td>{{ $r->asal_daerah }}</td><td>{{ $r->total }}</td></tr>@endforeach
    </table>

    <h3>Rekap per Jenis Tiket</h3>
    <table><tr><th>Jenis Tiket</th><th>Pengunjung</th></tr>
        @foreach ($perTiket as $r)<tr><td>{{ $r->nama }}</td><td>{{ $r->total }}</td></tr>@endforeach
    </table>

    <p style="margin-top:20px; text-align:right">Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
</body>
</html>