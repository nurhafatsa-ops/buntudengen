<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class KunjunganExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private string $dari, private string $sampai) {}

    public function collection(): Enumerable
    {
        return Kunjungan::with('jenisTiket', 'user')
            ->whereDate('tanggal', '>=', $this->dari)
            ->whereDate('tanggal', '<=', $this->sampai)
            ->orderBy('tanggal')
            ->get();
    }

    public function headings(): array
    {
        return ['Tanggal', 'Jenis Tiket', 'Jumlah Pengunjung', 'Asal Daerah', 'Petugas'];
    }

    public function map($k): array
    {
        return [$k->tanggal, $k->jenisTiket->nama, $k->jumlah_pengunjung, $k->asal_daerah, $k->user->name];
    }
}