<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    // Publik: wisatawan mengirim ulasan
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|max:1000',
        ]);

        $data['status'] = 'menunggu';
        Destinasi::firstOrFail()->ulasans()->create($data);

        return redirect('/destinasi#ulasan')
            ->with('sukses', 'Terima kasih, ulasanmu akan tampil setelah disetujui admin.');
    }

    // Admin: daftar ulasan
    public function index(Request $request)
    {
        $ulasans = Ulasan::query()
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.ulasan', compact('ulasans'));
    }

    // Admin: ubah status
    public function ubahStatus(Request $request, Ulasan $ulasan)
    {
        $data = $request->validate([
            'status' => 'required|in:menunggu,disetujui,ditolak',
        ]);

        $ulasan->update($data);
        return back()->with('sukses', 'Status ulasan diperbarui.');
    }

    public function destroy(Ulasan $ulasan)
    {
        $ulasan->delete();
        return back()->with('sukses', 'Ulasan dihapus.');
    }
}