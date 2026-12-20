@extends('layouts.app')
@section('title', 'Form Kunjungan')

@section('content')
    <div class="head">
        <div>
            <h1>{{ $kunjungan->exists ? 'Edit' : 'Tambah' }} Kunjungan</h1>
            <p>Isi data kunjungan wisatawan dengan lengkap</p>
        </div>
    </div>

    <div class="card" style="max-width:680px">
        <form method="POST" action="{{ $kunjungan->exists ? '/kunjungan/'.$kunjungan->id : '/kunjungan' }}">
            @csrf
            @if ($kunjungan->exists) @method('PUT') @endif

            <div class="grid g2">
                <div>
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', $kunjungan->tanggal ?? date('Y-m-d')) }}">
                    @error('tanggal') <div class="err">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label>Jenis Tiket</label>
                    <select name="jenis_tiket_id">
                        @foreach ($tikets as $t)
                            <option value="{{ $t->id }}" @selected(old('jenis_tiket_id', $kunjungan->jenis_tiket_id) == $t->id)>
                                {{ $t->nama }} (Rp {{ number_format($t->harga, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    @error('jenis_tiket_id') <div class="err">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label>Jumlah Pengunjung</label>
                    <input type="number" name="jumlah_pengunjung" min="1" value="{{ old('jumlah_pengunjung', $kunjungan->jumlah_pengunjung) }}">
                    @error('jumlah_pengunjung') <div class="err">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label>Asal Daerah</label>
                    <input type="text" name="asal_daerah" placeholder="Contoh: Palopo" value="{{ old('asal_daerah', $kunjungan->asal_daerah) }}">
                    @error('asal_daerah') <div class="err">{{ $message }}</div> @enderror
                </div>
            </div>

            <div style="margin-top:22px; display:flex; gap:10px">
                <button class="btn" type="submit">Simpan</button>
                <a class="btn garis" href="/kunjungan">Batal</a>
            </div>
        </form>
    </div>
@endsection