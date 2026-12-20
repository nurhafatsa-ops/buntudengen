<?php

namespace App\Http\Controllers;

use App\Exports\KunjunganExport;
use App\Models\Kunjungan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    private function data(Request $request): array
    {
        $dari = $request->dari ?: now()->startOfMonth()->toDateString();
        $sampai = $request->sampai ?: now()->toDateString();

        $base = fn () => Kunjungan::whereDate('tanggal', '>=', $dari)->whereDate('tanggal', '<=', $sampai);

        $total = $base()->sum('jumlah_pengunjung');

        $perHari = $base()->select('tanggal', DB::raw('SUM(jumlah_pengunjung) as total'))
            ->groupBy('tanggal')->orderBy('tanggal')->get();

        $perAsal = $base()->select('asal_daerah', DB::raw('SUM(jumlah_pengunjung) as total'))
            ->groupBy('asal_daerah')->orderByDesc('total')->get();

        $perTiket = $base()->join('jenis_tikets', 'jenis_tikets.id', '=', 'kunjungans.jenis_tiket_id')
            ->select('jenis_tikets.nama', DB::raw('SUM(kunjungans.jumlah_pengunjung) as total'))
            ->groupBy('jenis_tikets.nama')->orderByDesc('total')->get();

        $perBulan = $base()->select(DB::raw("DATE_FORMAT(tanggal, '%Y-%m') as bulan"), DB::raw('SUM(jumlah_pengunjung) as total'))
            ->groupBy('bulan')->orderBy('bulan')->get();

        return compact('dari', 'sampai', 'total', 'perHari', 'perAsal', 'perTiket', 'perBulan');
    }

    public function index(Request $request)
    {
        return view('laporan.index', $this->data($request));
    }

    public function pdf(Request $request)
    {
        $pdf = Pdf::loadView('laporan.pdf', $this->data($request))->setPaper('a4');
        return $pdf->download('laporan-kunjungan.pdf');
    }

    public function excel(Request $request)
    {
        $dari = $request->dari ?: now()->startOfMonth()->toDateString();
        $sampai = $request->sampai ?: now()->toDateString();
        return Excel::download(new KunjunganExport($dari, $sampai), 'laporan-kunjungan.xlsx');
    }
}