<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $hari = in_array((int) $request->hari, [7, 14, 30]) ? (int) $request->hari : 14;

        $total = Kunjungan::sum('jumlah_pengunjung');
        $hariIni = Kunjungan::whereDate('tanggal', today())->sum('jumlah_pengunjung');
        $kemarin = Kunjungan::whereDate('tanggal', today()->subDay())->sum('jumlah_pengunjung');

        $bulanIni = Kunjungan::whereYear('tanggal', now()->year)->whereMonth('tanggal', now()->month)->sum('jumlah_pengunjung');
        $lalu = now()->subMonthNoOverflow();
        $bulanLalu = Kunjungan::whereYear('tanggal', $lalu->year)->whereMonth('tanggal', $lalu->month)->sum('jumlah_pengunjung');

        $tren = fn ($baru, $lama) => $lama > 0 ? round(($baru - $lama) / $lama * 100) : null;
        $trenHari = $tren($hariIni, $kemarin);
        $trenBulan = $tren($bulanIni, $bulanLalu);

        // Grafik harian (hari tanpa data diisi 0)
        $mulai = today()->subDays($hari - 1);
        $perTanggal = Kunjungan::whereDate('tanggal', '>=', $mulai)->get()
            ->groupBy(fn ($k) => Carbon::parse($k->tanggal)->toDateString())
            ->map(fn ($g) => $g->sum('jumlah_pengunjung'));

        $labelHari = [];
        $dataHari = [];
        for ($i = 0; $i < $hari; $i++) {
            $t = $mulai->copy()->addDays($i);
            $labelHari[] = $t->format('d M');
            $dataHari[] = (int) ($perTanggal[$t->toDateString()] ?? 0);
        }

        // 6 bulan terakhir
        $labelBulan = [];
        $dataBulan = [];
        for ($i = 5; $i >= 0; $i--) {
            $b = now()->subMonthsNoOverflow($i);
            $labelBulan[] = $b->translatedFormat('M Y');
            $dataBulan[] = (int) Kunjungan::whereYear('tanggal', $b->year)->whereMonth('tanggal', $b->month)->sum('jumlah_pengunjung');
        }

        $semua = Kunjungan::with('jenisTiket')->get();

        $perAsal = $semua->groupBy('asal_daerah')->map(fn ($g) => $g->sum('jumlah_pengunjung'))->sortDesc();
        $perTiket = $semua->groupBy(fn ($k) => $k->jenisTiket->nama)->map(fn ($g) => $g->sum('jumlah_pengunjung'))->sortDesc();

        $rataRata = $semua->count() ? round($total / $semua->groupBy('tanggal')->count()) : 0;
        $tersibuk = $semua->groupBy('tanggal')->map(fn ($g) => $g->sum('jumlah_pengunjung'))->sortDesc();
        $hariTersibuk = $tersibuk->keys()->first();
        $angkaTersibuk = $tersibuk->first() ?? 0;

        $terbaru = Kunjungan::with('jenisTiket', 'user')->orderByDesc('tanggal')->orderByDesc('id')->limit(6)->get();

        return view('dashboard', compact(
            'hari', 'total', 'hariIni', 'bulanIni', 'trenHari', 'trenBulan',
            'labelHari', 'dataHari', 'labelBulan', 'dataBulan',
            'perAsal', 'perTiket', 'rataRata', 'hariTersibuk', 'angkaTersibuk', 'terbaru'
        ));
    }
}