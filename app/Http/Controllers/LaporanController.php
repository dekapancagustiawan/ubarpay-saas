<?php

namespace App\Http\Controllers;

use App\Models\TransaksiObat;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanPenjualanExport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function penjualan(Request $request)
    {
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        $dari = $request->get('dari', Carbon::today()->format('Y-m-01'));
        $sampai = $request->get('sampai', Carbon::today()->format('Y-m-d'));

        // $transaksi = TransaksiObat::with(['obat', 'customer'])
        //     ->where('tipe', 'keluar')
        //     ->whereBetween('created_at', [$dari, Carbon::parse($sampai)->endOfDay()])
        //     ->orderBy('created_at', 'DESC')
        //     ->get();

        $transaksi = TransaksiObat::with(['obat', 'customer', 'metodePembayaran'])
            ->where('tipe', 'keluar')
            ->whereBetween('created_at', [$dari, Carbon::parse($sampai)->endOfDay()])
            ->orderBy('created_at')
            ->get()
            ->groupBy(function ($item) {
                return $item->user_id . '|' . $item->created_at->format('Y-m-d H:i:s');
            });

        // $total = $transaksi->sum('total_harga');
        $total = $transaksi->flatten()->sum('total_harga');

        return view('laporan.penjualan', compact('menus', 'transaksi', 'dari', 'sampai', 'total'));
    }

    public function exportPdf(Request $request)
    {
        $dari = $request->get('dari');
        $sampai = $request->get('sampai');

        // $transaksi = TransaksiObat::with(['obat', 'customer'])
        //     ->where('tipe', 'keluar')
        //     ->whereBetween('created_at', [$dari, Carbon::parse($sampai)->endOfDay()])
        //     ->orderBy('created_at', 'DESC')
        //     ->get();
        $transaksi = TransaksiObat::with(['obat', 'customer', 'metodePembayaran'])
            ->where('tipe', 'keluar')
            ->whereBetween('created_at', [$dari, Carbon::parse($sampai)->endOfDay()])
            ->orderBy('created_at')
            ->get()
            ->groupBy(function ($item) {
                return $item->user_id . '|' . $item->created_at->format('Y-m-d H:i:s');
            });

        $pdf = PDF::loadView('laporan.penjualan_pdf', compact('transaksi', 'dari', 'sampai'));
        return $pdf->stream("Laporan_Penjualan_{$dari}_sampai_{$sampai}.pdf");
    }

    public function exportExcel(Request $request)
    {
        $dari = $request->get('dari');
        $sampai = $request->get('sampai');
        return Excel::download(new LaporanPenjualanExport($dari, $sampai), "Laporan_Penjualan_{$dari}_sampai_{$sampai}.xlsx");
    }

    public function pembelian(Request $request)
    {
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        $dari = $request->get('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->get('sampai', now()->toDateString());

        $transaksi = TransaksiObat::with(['obat', 'stok.supplier'])
            ->where('tipe', 'masuk')
            ->whereBetween('created_at', [$dari, now()->parse($sampai)->endOfDay()])
            ->orderBy('created_at', 'desc')
            ->get();

        $total = $transaksi->sum('total_harga');

        return view('laporan.pembelian', compact('menus', 'transaksi', 'dari', 'sampai', 'total'));
    }

    public function exportPembelianPdf(Request $request)
    {
        $dari = $request->get('dari');
        $sampai = $request->get('sampai');

        $transaksi = TransaksiObat::with(['obat', 'stok.supplier'])
            ->where('tipe', 'masuk')
            ->whereBetween('created_at', [$dari, now()->parse($sampai)->endOfDay()])
            ->orderBy('created_at', 'desc')
            ->get();

        $pdf = PDF::loadView('laporan.pembelian_pdf', compact('transaksi', 'dari', 'sampai'));
        return $pdf->stream("Laporan_Pembelian_{$dari}_sampai_{$sampai}.pdf");
    }

    public function exportPembelianExcel(Request $request)
    {
        $dari = $request->get('dari');
        $sampai = $request->get('sampai');
        return Excel::download(new \App\Exports\LaporanPembelianExport($dari, $sampai), "Laporan_Pembelian_{$dari}_sampai_{$sampai}.xlsx");
    }

    public function stok()
    {
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        $stok = \App\Models\Stok::with('obat')
            ->orderBy('tanggal_kadaluarsa', 'asc')
            ->get();

        return view('laporan.stok', compact('stok', 'menus'));
    }

    public function exportStokPdf()
    {
        $stok = \App\Models\Stok::with('obat')->orderBy('tanggal_kadaluarsa', 'asc')->get();
        $pdf = PDF::loadView('laporan.stok_pdf', compact('stok'));
        return $pdf->stream('Laporan_Stok_Kadaluarsa.pdf');
    }

    public function exportStokExcel()
    {
        return Excel::download(new \App\Exports\LaporanStokExport, 'Laporan_Stok_Kadaluarsa.xlsx');
    }

    public function laporanLabaRugi(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->endOfMonth()->toDateString());
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        // Total penjualan
        $totalPenjualan = \App\Models\TransaksiObat::where('tipe', 'keluar')
            ->whereBetween('created_at', [$dari, $sampai])
            ->sum('total_harga');

        // Total pembelian (pakai stok masuk)
        // $totalPembelian = \App\Models\Stok::whereBetween('created_at', [$dari, $sampai])
        //     ->sum(DB::raw('jumlah * harga_beli')); // pastikan ada kolom harga_beli
        $totalPembelian = \App\Models\TransaksiObat::where('tipe', 'masuk')
            ->whereBetween('created_at', [$dari, $sampai])
            ->sum('total_harga');
        
        // dd($totalPenjualan, $totalPembelian);

        $labaBersih = $totalPenjualan - $totalPembelian;

        return view('laporan.laba_rugi', compact('dari', 'menus', 'sampai', 'totalPenjualan', 'totalPembelian', 'labaBersih'));
    }

    public function exportLabaRugiPDF(Request $request)
    {
        $dari = $request->input('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->input('sampai', now()->endOfMonth()->toDateString());

        $totalPenjualan = \App\Models\TransaksiObat::where('tipe', 'keluar')
            ->whereBetween('created_at', [$dari, $sampai])
            ->sum('total_harga');

        // $totalPembelian = \App\Models\Stok::whereBetween('created_at', [$dari, $sampai])
        //     ->sum(DB::raw('jumlah * harga_beli'));
        $totalPembelian = \App\Models\TransaksiObat::where('tipe', 'masuk')
            ->whereBetween('created_at', [$dari, $sampai])
            ->sum('total_harga');

        $labaBersih = $totalPenjualan - $totalPembelian;

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('laporan.pdf.laba_rugi', compact(
            'dari', 'sampai', 'totalPenjualan', 'totalPembelian', 'labaBersih'
        ))->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-laba-rugi-'.$dari.'-'.$sampai.'.pdf');
    }


}
