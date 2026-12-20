@extends('layouts.publik')
@section('title', $d->nama)

@section('hero')
    <h1>{{ $d->nama }}</h1>
    <p>{{ $d->alamat }}</p>
    <a href="#ulasan">Lihat Ulasan</a>
@endsection

@section('content')
    <section id="informasi">
        <h2>Tentang Destinasi</h2>
        <p style="line-height:1.7; color:#334155">{{ $d->deskripsi }}</p>
        <div class="info">
            <div><b>Alamat</b>{{ $d->alamat }}</div>
            <div><b>Jam Operasional</b>{{ $d->jam_operasional }}</div>
        </div>
    </section>

    <div class="dua">
        <section id="fasilitas">
    <style>
        .foto-fas { display:grid; grid-template-columns:repeat(auto-fill,minmax(220px,1fr)); gap:12px; margin-top:22px; }
        .foto-fas a { display:block; aspect-ratio:4/3; overflow:hidden; border-radius:14px; }
        .foto-fas img { width:100%; height:100%; object-fit:cover; transition:transform .4s; }
        .foto-fas a:hover img { transform:scale(1.08); }
        .lb { position:fixed; inset:0; background:rgba(0,0,0,.88); display:none; align-items:center; justify-content:center; z-index:100; cursor:zoom-out; }
        .lb.show { display:flex; }
        .lb img { max-width:92vw; max-height:90vh; border-radius:12px; }
    </style>

    <h2>Fasilitas</h2>
    <ul class="daftar">
        @forelse ($d->fasilitas as $f)
            <li>✓ {{ $f->nama }}</li>
        @empty
            <li>Belum ada fasilitas.</li>
        @endforelse
    </ul>

    @php
        $dir = public_path('images/galeri');
        $foto = is_dir($dir)
            ? collect(\File::files($dir))
                ->filter(fn($x) => in_array(strtolower($x->getExtension()), ['jpg','jpeg','png','webp']))
                ->map(fn($x) => $x->getFilename())
                ->sort()
                ->values()
            : collect();
    @endphp

    @if ($foto->count())
        <div class="foto-fas">
            @foreach ($foto as $nama)
                <a href="/images/galeri/{{ $nama }}">
                    <img src="/images/galeri/{{ $nama }}" alt="Fasilitas Wisata Buntu Dengen Kambo" loading="lazy">
                </a>
            @endforeach
        </div>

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
    @endif
</section>

<section id="tiket">
    <h2>Harga Tiket</h2>
    <ul class="daftar">
        @forelse ($d->jenisTikets as $t)
            <li>{{ $t->nama }} <span class="harga">Rp {{ number_format($t->harga, 0, ',', '.') }}</span></li>
        @empty
            <li>Belum ada jenis tiket.</li>
        @endforelse
    </ul>
</section>
    </div>

    <section id="ulasan">
        <h2>Ulasan Pengunjung</h2>
        @if (session('sukses')) <div class="ok">{{ session('sukses') }}</div> @endif

        @forelse ($ulasans as $u)
            <div class="ulasan">
                <div class="av">{{ strtoupper(substr($u->nama, 0, 1)) }}</div>
                <div>
                    <strong>{{ $u->nama }}</strong> <span class="bintang">{{ str_repeat('★', $u->rating) }}</span><br>
                    <span style="color:#475569">{{ $u->komentar }}</span>
                </div>
            </div>
        @empty
            <p style="color:var(--mut)">Belum ada ulasan.</p>
        @endforelse

        <h2 style="margin-top:28px">Tulis Ulasan</h2>
        <form method="POST" action="/ulasan" style="max-width:460px">
            @csrf
            <label>Nama</label>
            <input type="text" name="nama" value="{{ old('nama') }}">
            @error('nama') <div class="err">{{ $message }}</div> @enderror

            <label>Rating</label>
            <select name="rating">
                @for ($i = 5; $i >= 1; $i--) <option value="{{ $i }}">{{ str_repeat('★', $i) }} ({{ $i }})</option> @endfor
            </select>

            <label>Komentar</label>
            <textarea name="komentar" rows="3">{{ old('komentar') }}</textarea>
            @error('komentar') <div class="err">{{ $message }}</div> @enderror

            <button class="btn" type="submit">Kirim Ulasan</button>
        </form>
    </section>
@endsection