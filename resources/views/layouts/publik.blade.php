@php
    // ---- Data (sesuaikan nama variabel di sini jika berbeda) ----
    $d = $d ?? ($destinasi ?? null);
    $fasilitas = collect($d->fasilitas ?? []);
    $tikets    = collect($d->jenisTikets ?? []);
    $ulasans   = collect($ulasans ?? ($d->ulasans ?? ($d->ulasan ?? [])));
    $rataRating = $ulasans->count() ? round($ulasans->avg('rating'), 1) : null;
    $hargaMin   = $tikets->count() ? $tikets->min('harga') : null;

    // ---- Foto: otomatis dari public/images/galeri (atau public/images/dengen*) ----
    $dirFoto = public_path('images/galeri');
    $urlFoto = '/images/galeri/';
    $pakaiPrefix = false;
    if (!is_dir($dirFoto)) { $dirFoto = public_path('images'); $urlFoto = '/images/'; $pakaiPrefix = true; }
    $foto = is_dir($dirFoto)
        ? collect(\File::files($dirFoto))
            ->filter(function ($x) use ($pakaiPrefix) {
                $ok = in_array(strtolower($x->getExtension()), ['jpg', 'jpeg', 'png', 'webp']);
                return $ok && (!$pakaiPrefix || str_starts_with(strtolower($x->getFilename()), 'dengen'));
            })
            ->map(fn($x) => $x->getFilename())->sort()->values()
        : collect();

    // ---- Video: isi ID YouTube di bawah, ATAU taruh file .mp4 di public/videos ----
    $youtubeId = ''; // contoh: 'dQw4w9WgXcQ' (kode setelah v= pada link YouTube)
    $dirVideo = public_path('videos');
    $video = is_dir($dirVideo)
        ? collect(\File::files($dirVideo))
            ->filter(fn($x) => in_array(strtolower($x->getExtension()), ['mp4', 'webm']))
            ->map(fn($x) => $x->getFilename())->sort()->first()
        : null;
    $tipeVideo = $video && strtolower(pathinfo($video, PATHINFO_EXTENSION)) === 'webm' ? 'video/webm' : 'video/mp4';
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Wisata Buntu Dengen Kambo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --p:#2563eb;
            --p2:#3b82f6;
            --pd:#1e3a8a;
            --acc:#f59e0b;    /* aksen emas */
            --mut:#64748b;
            --line:#e2e8f0;
            --bg:#f1f5f9;
            --grad:linear-gradient(135deg,#1e3a8a,#2563eb);
        }
        * { box-sizing:border-box; }
        html { scroll-behavior:smooth; }
        body { font-family:'Plus Jakarta Sans','Segoe UI',system-ui,sans-serif; margin:0; color:#0f172a; background:var(--bg); line-height:1.6; }

        /* ===== NAVBAR ===== */
        .nav { background:rgba(255,255,255,.85); backdrop-filter:blur(12px); -webkit-backdrop-filter:blur(12px);
               position:sticky; top:0; z-index:50; display:flex; justify-content:space-between; align-items:center;
               padding:12px 6%; border-bottom:1px solid transparent; transition:.3s; }
        .nav.scrolled { box-shadow:0 6px 24px rgba(15,47,107,.10); border-bottom-color:var(--line); }
        .brand { display:flex; align-items:center; gap:10px; color:var(--pd); font-weight:800; font-size:18px; text-decoration:none; }
        .brand i { width:34px; height:34px; border-radius:10px; background:var(--grad); color:#fff; display:flex; align-items:center; justify-content:center; font-style:normal; font-size:17px; }
        .menu { display:flex; gap:4px; align-items:center; }
        .menu a { color:#334155; text-decoration:none; padding:8px 14px; border-radius:999px; font-size:14px; font-weight:500; transition:.2s; }
        .menu a:hover, .menu a.active { background:#dbeafe; color:var(--p); }
        .menu a.login { background:var(--grad); color:#fff; font-weight:700; margin-left:6px; box-shadow:0 6px 16px rgba(37,99,235,.35); }
        .menu a.login:hover { transform:translateY(-1px); background:var(--grad); color:#fff; }
        .burger { display:none; background:none; border:0; font-size:26px; cursor:pointer; color:var(--pd); }

        /* ===== HERO ===== */
        .hero { position:relative; min-height:78vh; display:flex; flex-direction:column; align-items:center; justify-content:center;
                background:linear-gradient(rgba(11,31,75,.6),rgba(11,31,75,.7)), url('/images/hero.jpeg') center/cover, linear-gradient(135deg,#1e3a8a,#2563eb);
                color:#fff; text-align:center; padding:100px 16px 130px; overflow:hidden; }
        .hero::before { content:""; position:absolute; inset:0; background:radial-gradient(circle at 20% 20%,rgba(59,130,246,.25),transparent 45%),
                        radial-gradient(circle at 80% 70%,rgba(147,197,253,.18),transparent 45%); pointer-events:none; }
        .hero::after { content:""; position:absolute; left:0; right:0; bottom:-1px; height:90px;
                       background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 90' preserveAspectRatio='none'%3E%3Cpath fill='%23f1f5f9' d='M0,50 C240,100 480,0 720,40 C960,80 1200,10 1440,50 L1440,90 L0,90 Z'/%3E%3C/svg%3E") bottom/100% 100% no-repeat; }
        .hero > * { position:relative; z-index:1; animation:naik .9s ease both; }
        .hero h1 { font-size:clamp(32px,6vw,60px); font-weight:800; margin:0 0 12px; letter-spacing:-1px; text-shadow:0 4px 24px rgba(0,0,0,.35); }
        .hero p { color:#dbeafe; font-size:clamp(16px,2.2vw,20px); margin:0 0 30px; animation-delay:.15s; }
        .hero a { display:inline-block; background:#fff; color:var(--pd); padding:14px 32px; border-radius:999px; text-decoration:none; font-weight:700;
                  box-shadow:0 10px 28px rgba(0,0,0,.25); transition:.25s; animation-delay:.3s; }
        .hero a:hover { transform:translateY(-3px) scale(1.03); box-shadow:0 14px 34px rgba(0,0,0,.3); }

        /* ===== KONTEN ===== */
        main { max-width:1040px; margin:-70px auto 30px; padding:0 16px; position:relative; z-index:2; }
        section { background:#fff; padding:30px; border-radius:22px; margin-bottom:24px; border:1px solid rgba(30,58,138,.08);
                  box-shadow:0 10px 34px rgba(15,47,107,.08); scroll-margin-top:90px; transition:transform .3s, box-shadow .3s; }
        section:hover { transform:translateY(-4px); box-shadow:0 18px 44px rgba(15,47,107,.14); }
        h2 { color:var(--pd); margin:0 0 18px; font-size:26px; font-weight:800; position:relative; padding-bottom:12px; }
        h2::after { content:""; position:absolute; left:0; bottom:0; width:48px; height:4px; border-radius:4px; background:linear-gradient(90deg,var(--p),var(--p2)); }
        .dua { display:grid; grid-template-columns:1fr 1fr; gap:24px; margin-bottom:24px; }
        .dua section { margin-bottom:0; }

        .info { display:flex; gap:16px; flex-wrap:wrap; margin-top:18px; }
        .info div { background:linear-gradient(135deg,#eff6ff,#eff6ff); border:1px solid #dbeafe; padding:14px 20px; border-radius:14px; font-size:14px; min-width:170px; }
        .info b { display:block; color:var(--p); font-size:12px; text-transform:uppercase; letter-spacing:.6px; margin-bottom:2px; }

        .daftar { list-style:none; padding:0; margin:0; }
        .daftar li { padding:12px 10px; border-bottom:1px dashed var(--line); display:flex; justify-content:space-between; align-items:center; border-radius:10px; transition:.2s; }
        .daftar li:hover { background:#eff6ff; padding-left:16px; }
        .daftar li:last-child { border:0; }
        .harga { color:#fff; background:var(--grad); font-weight:700; padding:4px 14px; border-radius:999px; font-size:14px; }

        .ulasan { display:flex; gap:14px; padding:16px; margin-bottom:10px; background:#f8fafc; border-radius:16px; border:1px solid var(--line); transition:.2s; }
        .ulasan:hover { background:#eff6ff; border-color:#bfdbfe; }
        .av { width:46px; height:46px; border-radius:50%; background:var(--grad); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; flex-shrink:0; }
        .bintang { color:var(--acc); letter-spacing:2px; }

        /* ===== FORM ===== */
        label { display:block; margin-top:14px; font-size:13px; font-weight:700; color:#334155; }
        input, select, textarea { width:100%; padding:12px 14px; margin-top:6px; border:1.5px solid #cbd5e1; border-radius:12px; font:inherit; background:#fff; transition:.2s; }
        input:focus, select:focus, textarea:focus { outline:0; border-color:var(--p2); box-shadow:0 0 0 4px rgba(37,99,235,.15); }
        button.btn { margin-top:18px; padding:12px 24px; background:var(--grad); color:#fff; border:0; border-radius:12px; cursor:pointer; font-weight:700; font-family:inherit;
                     box-shadow:0 8px 20px rgba(37,99,235,.3); transition:.25s; }
        button.btn:hover { transform:translateY(-2px); box-shadow:0 12px 26px rgba(37,99,235,.4); }
        .ok { background:#dcfce7; color:#166534; padding:14px 16px; border-radius:12px; margin-bottom:16px; border-left:5px solid #22c55e; }
        .err { color:#b91c1c; font-size:13px; margin-top:4px; }

        /* ===== FOOTER ===== */
        footer { background:var(--pd); color:#cbd5e1; text-align:center; padding:40px 16px 28px; font-size:14px; margin-top:50px; }
        footer strong { display:block; color:#fff; font-size:18px; margin-bottom:6px; }
        footer small { display:block; margin-top:14px; color:#94a3b8; }

        /* ===== TOMBOL KE ATAS ===== */
        .ke-atas { position:fixed; right:20px; bottom:20px; width:46px; height:46px; border-radius:50%; border:0; background:var(--grad); color:#fff; font-size:20px; cursor:pointer;
                   box-shadow:0 8px 22px rgba(37,99,235,.45); opacity:0; pointer-events:none; transform:translateY(10px); transition:.3s; z-index:40; }
        .ke-atas.show { opacity:1; pointer-events:auto; transform:none; }

        /* ===== ANIMASI ===== */
        @keyframes naik { from { opacity:0; transform:translateY(24px); } to { opacity:1; transform:none; } }
        .reveal-init { opacity:0; transform:translateY(30px); transition:opacity .7s ease, transform .7s ease, box-shadow .3s; }
        .reveal-init.show { opacity:1; transform:none; }
        .reveal-init.show:hover { transform:translateY(-4px); }

        /* ===== RESPONSIF ===== */
        @media (max-width:760px) {
            .burger { display:block; }
            .menu { position:absolute; top:100%; left:0; right:0; background:#fff; flex-direction:column; align-items:stretch; padding:10px 6% 16px;
                    border-bottom:1px solid var(--line); box-shadow:0 14px 24px rgba(15,47,107,.12); display:none; }
            .menu.open { display:flex; }
            .menu a { padding:12px 14px; }
            .menu a.login { margin:6px 0 0; text-align:center; }
            .dua { grid-template-columns:1fr; }
            .hero { min-height:64vh; padding:80px 16px 120px; }
            section { padding:22px; }
        }
        @media (prefers-reduced-motion:reduce) { * { animation:none !important; transition:none !important; } .reveal-init { opacity:1; transform:none; } }
    </style>
</head>
<body>
    <header class="nav" id="nav">
        <a class="brand" href="/destinasi"><i>&#9962;</i> Buntu Dengen Kambo</a>
        <button class="burger" id="burger" aria-label="Menu">&#9776;</button>
        <nav class="menu" id="menu">
            <a href="/destinasi#informasi">Informasi</a>
            <a href="/destinasi#fasilitas">Fasilitas</a>
            <a href="/destinasi#tiket">Harga Tiket</a>
            <a href="/destinasi#ulasan">Ulasan</a>
            @auth <a class="login" href="/dashboard">Panel</a>
            @else <a class="login" href="/login">Login Petugas</a> @endauth
        </nav>
    </header>

    <div class="hero">
    <h1>{{ $d->nama }}</h1>
    <p>{{ $d->alamat }}</p>
    <a href="#informasi">Jelajahi Destinasi</a>
    </div>

    <main>
<style>
    /* ===== Statistik ===== */
    .statistik { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:24px; }
    .stat { background:#fff; border-radius:18px; padding:18px 14px; text-align:center; box-shadow:0 10px 34px rgba(15,47,107,.10); border:1px solid rgba(30,58,138,.08); }
    .stat .ang { display:block; font-size:24px; font-weight:800; color:var(--pd); line-height:1.2; }
    .stat .ket { font-size:12px; color:var(--mut); text-transform:uppercase; letter-spacing:.6px; }

    /* ===== Tentang ===== */
    .tentang { display:block; }
    .peta { margin-top:22px; border-radius:16px; overflow:hidden; border:1px solid var(--line); }
    .peta iframe { width:100%; height:300px; border:0; display:block; }
    .btn-arah { display:inline-block; margin-top:12px; padding:10px 20px; border-radius:999px; background:var(--grad); color:#fff; text-decoration:none; font-weight:700; font-size:14px; }

    /* ===== Foto fasilitas ===== */
    .foto-fas { display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:12px; margin-top:22px; }
    .foto-fas a { display:block; aspect-ratio:4/3; overflow:hidden; border-radius:14px; }
    .foto-fas img { width:100%; height:100%; object-fit:cover; transition:transform .4s; }
    .foto-fas a:hover img { transform:scale(1.08); }
    .lb { position:fixed; inset:0; background:rgba(0,0,0,.88); display:none; align-items:center; justify-content:center; z-index:100; cursor:zoom-out; }
    .lb.show { display:flex; }
    .lb img { max-width:92vw; max-height:90vh; border-radius:12px; }

    /* ===== Video ===== */
    .video-wrap { position:relative; aspect-ratio:16/9; border-radius:16px; overflow:hidden; background:#000; }
    .video-wrap iframe, .video-wrap video { position:absolute; inset:0; width:100%; height:100%; border:0; }

    /* ===== Ulasan ===== */
    .ringkas { display:flex; align-items:center; gap:14px; margin-bottom:18px; flex-wrap:wrap; }
    .ringkas .besar { font-size:40px; font-weight:800; color:var(--pd); line-height:1; }
    .ulasan b { color:var(--pd); }
    .ulasan small { color:var(--mut); }
    .ulasan p { margin:4px 0 0; }
    .cta { text-align:center; background:var(--grad); color:#fff; }
    .cta h2 { color:#fff; }
    .cta h2::after { left:50%; transform:translateX(-50%); background:#fff; }
    .cta a { display:inline-block; margin-top:6px; background:#fff; color:var(--pd); padding:12px 28px; border-radius:999px; text-decoration:none; font-weight:700; }

    @media (max-width:760px) {
        .statistik { grid-template-columns:repeat(2,1fr); }
    }
</style>

{{-- ===== Statistik ===== --}}
<div class="statistik">
    <div class="stat"><span class="ang">{{ $d->jam_operasional }}</span><span class="ket">Jam Buka</span></div>
    <div class="stat"><span class="ang">{{ $hargaMin !== null ? 'Rp ' . number_format($hargaMin, 0, ',', '.') : '-' }}</span><span class="ket">Tiket Mulai</span></div>
    <div class="stat"><span class="ang">{{ $fasilitas->count() }}</span><span class="ket">Fasilitas</span></div>
    <div class="stat"><span class="ang">{{ $rataRating ? '★ ' . $rataRating : '-' }}</span><span class="ket">Rating ({{ $ulasans->count() }} ulasan)</span></div>
</div>

{{-- ===== Tentang Destinasi ===== --}}
<section id="informasi">
    <h2>Tentang Destinasi</h2>
    <div class="tentang">
        <div>
            <p>{!! nl2br(e($d->deskripsi)) !!}</p>
            <div class="info">
                <div><b>Alamat</b>{{ $d->alamat }}</div>
                <div><b>Jam Operasional</b>{{ $d->jam_operasional }}</div>
            </div>
        </div>
    </div>

    <div class="peta">
        <iframe src="https://www.google.com/maps?q=Buntu+Dengen+Kambo+Palopo&output=embed" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
    <a class="btn-arah" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=Buntu+Dengen+Kambo+Palopo">Petunjuk Arah</a>
</section>

{{-- ===== Video ===== --}}
@if ($youtubeId || $video)
<section id="video">
    <h2>Video</h2>
    <div class="video-wrap">
        @if ($youtubeId)
            <iframe src="https://www.youtube.com/embed/{{ $youtubeId }}" title="Video Wisata Buntu Dengen Kambo" loading="lazy" allowfullscreen
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
        @else
            <video controls preload="metadata" playsinline>
                <source src="/videos/{{ $video }}" type="{{ $tipeVideo }}">
                Browser Anda tidak mendukung pemutar video.
            </video>
        @endif
    </div>
</section>
@endif

{{-- ===== Fasilitas + Foto ===== --}}
<section id="fasilitas">
    <h2>Fasilitas</h2>
    <ul class="daftar">
        @forelse ($fasilitas as $f)
            <li>✓ {{ $f->nama }}</li>
        @empty
            <li>Belum ada fasilitas.</li>
        @endforelse
    </ul>

    @if ($foto->count())
        <div class="foto-fas">
            @foreach ($foto as $nama)
                <a href="{{ $urlFoto }}{{ $nama }}">
                    <img src="{{ $urlFoto }}{{ $nama }}" alt="Fasilitas Wisata Buntu Dengen Kambo" loading="lazy">
                </a>
            @endforeach
        </div>
    @endif
</section>

{{-- ===== Harga Tiket ===== --}}
<section id="tiket">
    <h2>Harga Tiket</h2>
    <ul class="daftar">
        @forelse ($tikets as $t)
            <li>{{ $t->nama }} <span class="harga">Rp {{ number_format($t->harga, 0, ',', '.') }}</span></li>
        @empty
            <li>Belum ada jenis tiket.</li>
        @endforelse
    </ul>
</section>

{{-- ===== Ulasan ===== --}}
<section id="ulasan">
    <h2>Ulasan Pengunjung</h2>

    @if ($rataRating)
        <div class="ringkas">
            <span class="besar">{{ $rataRating }}</span>
            <div>
                <div class="bintang">{{ str_repeat('★', (int) round($rataRating)) }}{{ str_repeat('☆', 5 - (int) round($rataRating)) }}</div>
                <small>dari {{ $ulasans->count() }} ulasan</small>
            </div>
        </div>
    @endif

    @forelse ($ulasans as $u)
        @php
            $namaU = $u->nama ?? ($u->nama_pengunjung ?? 'Pengunjung');
            $r = max(0, min(5, (int) ($u->rating ?? 5)));
            $isiU = $u->komentar ?? ($u->isi ?? ($u->ulasan ?? ''));
        @endphp
        <div class="ulasan">
            <div class="av">{{ strtoupper(mb_substr($namaU, 0, 1)) }}</div>
            <div>
                <b>{{ $namaU }}</b> <small>{{ optional($u->created_at)->format('d M Y') }}</small>
                <div class="bintang">{{ str_repeat('★', $r) }}{{ str_repeat('☆', 5 - $r) }}</div>
                <p>{{ $isiU }}</p>
            </div>
        </div>
    @empty
        <p>Belum ada ulasan. Jadilah yang pertama!</p>
    @endforelse

    <h2 id="form-ulasan" style="margin-top:28px">Tulis Ulasan</h2>
    @php $pesan = session('sukses') ?? (session('success') ?? session('status')); @endphp
    @if ($pesan) <div class="ok">{{ $pesan }}</div> @endif

    {{-- Sesuaikan action dan name input dengan route ulasan Anda --}}
    <form method="POST" action="/ulasan">
        @csrf
        <label>Nama</label>
        <input type="text" name="nama" value="{{ old('nama') }}" required>
        @error('nama') <div class="err">{{ $message }}</div> @enderror

        <label>Penilaian</label>
        <select name="rating">
            @for ($i = 5; $i >= 1; $i--)
                <option value="{{ $i }}" @selected(old('rating', 5) == $i)>{{ str_repeat('★', $i) }} ({{ $i }})</option>
            @endfor
        </select>

        <label>Ulasan Anda</label>
        <textarea name="komentar" rows="4" required>{{ old('komentar') }}</textarea>
        @error('komentar') <div class="err">{{ $message }}</div> @enderror

        <button class="btn" type="submit">Kirim Ulasan</button>
    </form>
</section>

{{-- ===== Ajakan ===== --}}
<section class="cta">
    <h2>Siap Berkunjung?</h2>
    <p>Nikmati pemandangan, udara sejuk, dan suasana alam Kota Palopo bersama keluarga dan teman.</p>
    <a target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=Buntu+Dengen+Kambo+Palopo">Buka di Google Maps</a>
</section>

{{-- Lightbox foto --}}
<div class="lb" id="lb"><img id="lbImg" alt=""></div>
<script>
    document.querySelectorAll('.foto-fas a').forEach(function (a) {
        a.addEventListener('click', function (e) {
            e.preventDefault();
            document.getElementById('lbImg').src = a.href;
            document.getElementById('lb').classList.add('show');
        });
    });
    document.getElementById('lb').addEventListener('click', function () { this.classList.remove('show'); });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') document.getElementById('lb').classList.remove('show');
    });
</script>
</main>

    <footer>
        <strong>Wisata Buntu Dengen Kambo</strong>
        Destinasi wisata alam di Kota Palopo, Sulawesi Selatan
        <small>&copy; {{ date('Y') }} Wisata Buntu Dengen Kambo, Kota Palopo</small>
    </footer>

    <button class="ke-atas" id="keAtas" aria-label="Ke atas">&uarr;</button>

    <script>
        (function () {
            var nav = document.getElementById('nav');
            var menu = document.getElementById('menu');
            var keAtas = document.getElementById('keAtas');

            // Menu mobile
            document.getElementById('burger').addEventListener('click', function () { menu.classList.toggle('open'); });
            menu.addEventListener('click', function (e) { if (e.target.tagName === 'A') menu.classList.remove('open'); });

            // Bayangan navbar + tombol ke atas
            function onScroll() {
                nav.classList.toggle('scrolled', window.scrollY > 10);
                keAtas.classList.toggle('show', window.scrollY > 400);
            }
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
            keAtas.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

            // Animasi muncul saat di-scroll
            if ('IntersectionObserver' in window) {
                var io = new IntersectionObserver(function (items) {
                    items.forEach(function (it) { if (it.isIntersecting) { it.target.classList.add('show'); io.unobserve(it.target); } });
                }, { threshold: 0.12 });
                document.querySelectorAll('main section').forEach(function (s) { s.classList.add('reveal-init'); io.observe(s); });

                // Tandai menu aktif sesuai bagian yang sedang dilihat
                var links = Array.prototype.slice.call(menu.querySelectorAll('a[href*="#"]'));
                var spy = new IntersectionObserver(function (items) {
                    items.forEach(function (it) {
                        if (it.isIntersecting) {
                            links.forEach(function (a) {
                                a.classList.toggle('active', a.getAttribute('href').split('#')[1] === it.target.id);
                            });
                        }
                    });
                }, { rootMargin: '-40% 0px -55% 0px' });
                links.forEach(function (a) {
                    var el = document.getElementById(a.getAttribute('href').split('#')[1]);
                    if (el) spy.observe(el);
                });
            }
        })();
    </script>
</body>
</html>