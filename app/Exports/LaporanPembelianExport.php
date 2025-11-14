<?php

namespace App\Exports;

use App\Models\TransaksiObat;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanPembelianExport implements FromCollection, WithHeadings
{
    protected $dari, $sampai;

    public function __construct($dari, $sampai)
    {
        $this->dari = $dari;
        $this->sampai = $sampai;
    }

    public function collection()
    {
        return TransaksiObat::with(['obat', 'stok.supplier'])
            ->where('tipe', 'masuk')
            ->whereBetween('created_at', [$this->dari, Carbon::parse($this->sampai)->endOfDay()])
            ->get()
            ->map(function ($t) {
                return [
                    'Tanggal' => $t->created_at->format('d/m/Y'),
                    'Obat' => $t->obat->nama ?? '-',
                    'Supplier' => $t->stok->supplier->nama ?? '-',
                    'Jumlah' => $t->jumlah,
                    'Harga Beli' => number_format($t->harga_satuan, 0, ',', '.'),
                    'Total' => number_format($t->total_harga, 0, ',', '.'),
                ];
            });
    }

    public function headings(): array
    {
        return ['Tanggal', 'Produk', 'Supplier', 'Jumlah', 'Harga Beli', 'Total'];
    }
}
