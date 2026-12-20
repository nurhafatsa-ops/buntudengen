<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\Fasilitas;
use App\Models\JenisTiket;
use Illuminate\Http\Request;

class DestinasiAdminController extends Controller
{
    public function edit()
    {
        $d = Destinasi::with('fasilitas', 'jenisTikets')->firstOrFail();
        return view('admin.destinasi', compact('d'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'alamat' => 'required|string|max:255',
            'jam_operasional' => 'nullable|string|max:100',
        ]);

        Destinasi::firstOrFail()->update($data);
        return back()->with('sukses', 'Informasi destinasi berhasil diperbarui.');
    }

    public function storeFasilitas(Request $request)
    {
        $data = $request->validate(['nama' => 'required|string|max:100']);
        Destinasi::firstOrFail()->fasilitas()->create($data);
        return back()->with('sukses', 'Fasilitas ditambahkan.');
    }

    public function destroyFasilitas(Fasilitas $fasilitas)
    {
        $fasilitas->delete();
        return back()->with('sukses', 'Fasilitas dihapus.');
    }

    public function storeTiket(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
        ]);
        Destinasi::firstOrFail()->jenisTikets()->create($data);
        return back()->with('sukses', 'Jenis tiket ditambahkan.');
    }

    public function updateTiket(Request $request, JenisTiket $tiket)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
        ]);
        $tiket->update($data);
        return back()->with('sukses', 'Jenis tiket diperbarui.');
    }

    public function destroyTiket(JenisTiket $tiket)
    {
        $tiket->delete();
        return back()->with('sukses', 'Jenis tiket dihapus.');
    }
}