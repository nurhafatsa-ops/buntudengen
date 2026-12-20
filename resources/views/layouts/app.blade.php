<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel') - Buntu Dengen Kambo</title>
    <style>
        :root { --p:#2563eb; --pd:#1e3a8a; --nav:#0b1f4b; --ink:#0f172a; --mut:#64748b; --line:#e5e7eb; --bg:#f1f5f9; }
        * { box-sizing:border-box; }
        body { font-family:'Segoe UI',system-ui,sans-serif; margin:0; background:var(--bg); color:var(--ink); }
        .wrap { display:flex; min-height:100vh; }
        svg { width:18px; height:18px; stroke:currentColor; fill:none; stroke-width:2; stroke-linecap:round; stroke-linejoin:round; flex-shrink:0; }

        /* Sidebar */
        .side { width:250px; background:linear-gradient(180deg,#0b1f4b,#10307a); color:#cbd5e1; padding:20px 14px; display:flex; flex-direction:column; gap:4px; position:sticky; top:0; height:100vh; }
        .logo { display:flex; align-items:center; gap:10px; padding:4px 10px 22px; border-bottom:1px solid rgba(255,255,255,.1); margin-bottom:14px; }
        .logo .mark { width:38px; height:38px; border-radius:10px; background:linear-gradient(135deg,#3b82f6,#1d4ed8); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; overflow:hidden; }
        .logo .mark img { width:100%; height:100%; object-fit:contain; }
        .logo b { display:block; color:#fff; line-height:1.15; }
        .logo small { color:#93c5fd; font-size:12px; }
        .grp { font-size:11px; letter-spacing:.08em; text-transform:uppercase; color:#7f93bd; padding:10px 12px 4px; }
        .side a.item { display:flex; align-items:center; gap:12px; padding:11px 14px; border-radius:10px; color:#cbd5e1; text-decoration:none; font-size:14px; transition:.15s; }
        .side a.item:hover { background:rgba(255,255,255,.08); color:#fff; }
        .side a.item.aktif { background:#fff; color:var(--pd); font-weight:600; box-shadow:0 4px 12px rgba(0,0,0,.2); }
        .side .bawah { margin-top:auto; display:flex; align-items:center; gap:10px; padding:12px; background:rgba(255,255,255,.07); border-radius:12px; font-size:13px; }
        .avatar { width:36px; height:36px; border-radius:50%; background:#3b82f6; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; flex-shrink:0; }
        .bawah b { color:#fff; display:block; }

        /* Konten */
        .konten { flex:1; min-width:0; }
        .topbar { display:flex; justify-content:space-between; align-items:center; background:#fff; border-bottom:1px solid var(--line); padding:14px 28px; position:sticky; top:0; z-index:5; }
        .topbar h2 { margin:0; font-size:18px; color:var(--pd); }
        .topbar .kanan { display:flex; align-items:center; gap:14px; font-size:14px; color:var(--mut); }
        .topbar form { margin:0; }
        .topbar button { display:flex; align-items:center; gap:6px; background:#fff; border:1px solid var(--line); padding:7px 12px; border-radius:8px; cursor:pointer; color:var(--ink); }
        .topbar button:hover { background:#fef2f2; color:#b91c1c; border-color:#fecaca; }
        main { padding:28px; max-width:1200px; }
        .head { display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:12px; margin-bottom:22px; }
        .head h1 { margin:0; font-size:26px; color:var(--pd); }
        .head p { margin:4px 0 0; color:var(--mut); font-size:14px; }

        /* Komponen */
        .card { background:#fff; border-radius:16px; padding:22px; box-shadow:0 1px 3px rgba(15,23,42,.06),0 8px 24px rgba(15,23,42,.04); border:1px solid #eef2f7; }
        .card h3 { margin:0 0 14px; font-size:16px; color:var(--pd); }
        .grid { display:grid; gap:18px; }
        .g4 { grid-template-columns:repeat(4,1fr); }
        .g21 { grid-template-columns:2fr 1fr; }
        .g2 { grid-template-columns:1fr 1fr; }
        .mb { margin-bottom:18px; }
        .stat { display:flex; align-items:center; gap:16px; }
        .stat .ic { width:52px; height:52px; border-radius:14px; display:flex; align-items:center; justify-content:center; }
        .stat .ic svg { width:26px; height:26px; }
        .stat small { color:var(--mut); font-size:13px; }
        .stat .angka { font-size:28px; font-weight:700; color:var(--ink); line-height:1.1; }
        .c-biru { background:#dbeafe; color:#1d4ed8; } .c-hijau { background:#dcfce7; color:#15803d; }
        .c-ungu { background:#ede9fe; color:#6d28d9; } .c-oranye { background:#ffedd5; color:#c2410c; }

        a.btn, button.btn { display:inline-flex; align-items:center; gap:6px; padding:9px 16px; background:var(--p); color:#fff; border:0; border-radius:9px; text-decoration:none; cursor:pointer; font-size:14px; font-weight:500; transition:.15s; }
        .btn:hover { filter:brightness(1.1); }
        .btn.merah { background:#ef4444; } .btn.abu { background:#f59e0b; } .btn.garis { background:#fff; color:var(--ink); border:1px solid var(--line); }
        .btn.kecil { padding:6px 11px; font-size:13px; }
        .ok { background:#dcfce7; color:#166534; padding:12px 16px; border-radius:10px; margin-bottom:18px; border:1px solid #bbf7d0; }
        .err { color:#b91c1c; font-size:13px; margin-top:4px; }
        .tabel { overflow-x:auto; }
        table { width:100%; border-collapse:collapse; }
        th { text-align:left; font-size:12px; text-transform:uppercase; letter-spacing:.04em; color:var(--mut); padding:10px 12px; background:#f8fafc; border-bottom:1px solid var(--line); }
        td { padding:13px 12px; border-bottom:1px solid #f1f5f9; font-size:14px; }
        tr:hover td { background:#fafcff; }
        .aksi { display:flex; gap:6px; flex-wrap:wrap; } .aksi form { margin:0; }
        label { display:block; margin-top:14px; font-size:13px; font-weight:600; color:#334155; }
        input, select, textarea { width:100%; padding:10px 12px; margin-top:5px; border:1px solid #cbd5e1; border-radius:9px; font:inherit; background:#fff; }
        input:focus, select:focus, textarea:focus { outline:2px solid #bfdbfe; border-color:var(--p); }
        .filter { display:flex; gap:10px; flex-wrap:wrap; align-items:center; }
        .filter input, .filter select { width:auto; margin:0; }
        .badge { padding:4px 11px; border-radius:999px; font-size:12px; font-weight:600; display:inline-block; }
        .b-disetujui { background:#dcfce7; color:#166534; } .b-menunggu { background:#fef3c7; color:#92400e; } .b-ditolak { background:#fee2e2; color:#991b1b; }
        .b-info { background:#dbeafe; color:#1d4ed8; }
        .bintang { color:#f59e0b; letter-spacing:1px; }
        .chip { display:inline-flex; align-items:center; gap:8px; background:#eff6ff; color:var(--pd); padding:6px 8px 6px 14px; border-radius:999px; font-size:14px; margin:0 8px 8px 0; }
        .chip form { margin:0; } .chip button { border:0; background:#dbeafe; color:#1d4ed8; width:22px; height:22px; border-radius:50%; cursor:pointer; line-height:1; }
        .chip button:hover { background:#ef4444; color:#fff; }

        .pagination { display:flex; gap:4px; list-style:none; padding:0; margin:0; flex-wrap:wrap; }
        .pagination .page-link { display:block; padding:7px 13px; border:1px solid var(--line); border-radius:8px; text-decoration:none; color:var(--p); background:#fff; }
        .pagination .active .page-link { background:var(--p); color:#fff; border-color:var(--p); }
        .pagination .disabled .page-link { color:#94a3b8; }
        nav[role="navigation"] svg { width:18px; height:18px; }

        @media (max-width:1000px) { .g4 { grid-template-columns:1fr 1fr; } .g21, .g2 { grid-template-columns:1fr; } }
        @media (max-width:800px) {
            .wrap { flex-direction:column; }
            .side { width:100%; height:auto; position:static; flex-direction:row; flex-wrap:wrap; }
            .logo { width:100%; } .grp, .side .bawah { display:none; }
            .g4 { grid-template-columns:1fr; } main { padding:16px; }
        }
    </style>
</head>
<body>
<div class="wrap">
    <aside class="side">
        <div class="logo">
            <div class="mark"><img src="/images/logo.png" alt="" onerror="this.remove()">B</div>
            <div><b>Buntu Dengen Kambo</b><small>Rekap Kunjungan</small></div>
        </div>

        <div class="grp">Menu</div>
        <a class="item {{ request()->is('dashboard') ? 'aktif' : '' }}" href="/dashboard">
            <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>Dashboard</a>
        <a class="item {{ request()->is('kunjungan*') ? 'aktif' : '' }}" href="/kunjungan">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>Kunjungan</a>

        @if (auth()->user()->role === 'admin')
            <a class="item {{ request()->is('laporan*') ? 'aktif' : '' }}" href="/laporan">
                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8"/></svg>Laporan</a>

            <div class="grp">Pengelolaan</div>
            <a class="item {{ request()->is('admin/destinasi*') ? 'aktif' : '' }}" href="/admin/destinasi">
                <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>Destinasi</a>
            <a class="item {{ request()->is('admin/ulasan*') ? 'aktif' : '' }}" href="/admin/ulasan">
                <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>Ulasan</a>
            <a class="item {{ request()->is('admin/pengguna*') ? 'aktif' : '' }}" href="/admin/pengguna">
                <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>Pengguna</a>
        @endif

        <div class="grp">Lainnya</div>
        <a class="item" href="/destinasi" target="_blank">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20 15 15 0 0 1 0-20z"/></svg>Halaman Publik</a>

        <div class="bawah">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div><b>{{ auth()->user()->name }}</b>{{ ucfirst(auth()->user()->role) }}</div>
        </div>
    </aside>

    <div class="konten">
        <div class="topbar">
            <h2>@yield('title', 'Panel')</h2>
            <div class="kanan">
                <span>Halo, <b style="color:var(--ink)">{{ auth()->user()->name }}</b></span>
                <form method="POST" action="/logout">@csrf
                    <button><svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>Logout</button>
                </form>
            </div>
        </div>
        <main>
            @if (session('sukses')) <div class="ok">{{ session('sukses') }}</div> @endif
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>