<?php

namespace App\Http\Controllers;

use App\Models\JenisTiket;
use App\Models\Kunjungan;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $kunjungans = Kunjungan::with('jenisTiket', 'user')
            ->when($request->q, fn ($q) => $q->where('asal_daerah', 'like', '%' . $request->q . '%'))
            ->when($request->dari, fn ($q) => $q->whereDate('tanggal', '>=', $request->dari))
            ->when($request->sampai, fn ($q) => $q->whereDate('tanggal', '<=', $request->sampai))
            ->orderByDesc('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('kunjungan.index', compact('kunjungans'));
    }

    public function create()
    {
        $tikets = JenisTiket::all();
        return view('kunjungan.form', ['kunjungan' => new Kunjungan(), 'tikets' => $tikets]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = auth()->id();
        Kunjungan::create($data);
        return redirect('/kunjungan')->with('sukses', 'Data kunjungan berhasil ditambahkan.');
    }

    public function edit(Kunjungan $kunjungan)
    {
        $tikets = JenisTiket::all();
        return view('kunjungan.form', compact('kunjungan', 'tikets'));
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $kunjungan->update($this->validated($request));
        return redirect('/kunjungan')->with('sukses', 'Data kunjungan berhasil diubah.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        $kunjungan->delete();
        return redirect('/kunjungan')->with('sukses', 'Data kunjungan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'jenis_tiket_id' => 'required|exists:jenis_tikets,id',
            'tanggal' => 'required|date',
            'jumlah_pengunjung' => 'required|integer|min:1',
            'asal_daerah' => 'required|string|max:100',
        ]);
    }
}