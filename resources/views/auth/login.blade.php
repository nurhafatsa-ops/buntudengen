<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Petugas - Buntu Dengen Kambo</title>
    <style>
        * { box-sizing:border-box; }
        body { font-family:'Segoe UI',sans-serif; margin:0; min-height:100vh; display:flex; }
        .kiri { flex:1.1; background:linear-gradient(135deg,rgba(11,31,75,.88),rgba(37,99,235,.75)), url('/images/hero.jpeg') center/cover, #1e3a8a;
                color:#fff; display:flex; flex-direction:column; justify-content:center; padding:60px; }
        .kiri h1 { font-size:36px; margin:0 0 12px; }
        .kiri p { color:#dbeafe; font-size:16px; max-width:420px; line-height:1.6; }
        .kanan { flex:1; display:flex; align-items:center; justify-content:center; background:#f1f5f9; padding:24px; }
        .box { background:#fff; padding:38px; border-radius:20px; width:380px; max-width:100%; box-shadow:0 20px 50px rgba(15,47,107,.15); }
        .ikon { width:60px; height:60px; border-radius:16px; background:linear-gradient(135deg,#3b82f6,#1d4ed8); color:#fff; display:flex; align-items:center; justify-content:center; font-size:26px; margin-bottom:18px; }
        h2 { margin:0 0 4px; color:#0f2f6b; } .sub { color:#64748b; font-size:14px; margin:0 0 6px; }
        label { display:block; font-size:13px; font-weight:600; color:#334155; margin-top:16px; }
        input { width:100%; padding:12px; margin-top:5px; border:1px solid #cbd5e1; border-radius:10px; font:inherit; }
        input:focus { outline:2px solid #bfdbfe; border-color:#2563eb; }
        button { width:100%; margin-top:24px; padding:13px; background:linear-gradient(135deg,#2563eb,#1d4ed8); color:#fff; border:0; border-radius:10px; font-size:15px; font-weight:600; cursor:pointer; }
        button:hover { filter:brightness(1.1); }
        .err { background:#fee2e2; color:#991b1b; font-size:13px; padding:10px 12px; border-radius:8px; margin-top:16px; }
        .back { display:block; text-align:center; margin-top:18px; font-size:13px; color:#64748b; text-decoration:none; }
        @media (max-width:800px) { .kiri { display:none; } }
    </style>
</head>
<body>
    <div class="kiri">
        <h1>Sistem Informasi<br>Rekap Kunjungan</h1>
        <p>Wisata Buntu Dengen Kambo, Kota Palopo. Catat kunjungan, pantau statistik, dan kelola informasi destinasi dalam satu tempat.</p>
    </div>
    <div class="kanan">
        <div class="box">
            <div class="ikon">&#128100;</div>
            <h2>Login</h2>
            <p class="sub">Masuk untuk mengakses dashboard</p>
            <form method="POST" action="/login">
                @csrf
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
                @error('email') <div class="err">{{ $message }}</div> @enderror
                <button type="submit">Masuk &rarr;</button>
            </form>
            <a class="back" href="/destinasi">&larr; Kembali ke halaman publik</a>
        </div>
    </div>
</body>
</html>