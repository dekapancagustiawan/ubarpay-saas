<?php

namespace App\Exports;

use App\Models\Stok;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanStokExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Stok::with('obat')->get()->map(function ($s) {
            return [
                'Kode Obat' => $s->obat->kode ?? '-',
                'Nama Obat' => $s->obat->nama ?? '-',
                'Batch' => $s->batch,
                'Jumlah' => $s->jumlah,
                'Kadaluarsa' => $s->tanggal_kadaluarsa,
            ];
        });
    }

    public function headings(): array
    {
        return ['Kode Obat', 'Nama Produk', 'Batch', 'Jumlah', 'Kadaluarsa'];
    }
}
