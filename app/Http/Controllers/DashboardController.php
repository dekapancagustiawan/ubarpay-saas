<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\KategoriObat;
use App\Models\MetodePembayaran;
use App\Models\Obat;
use App\Models\Stok;
use App\Models\TransaksiObat;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::user()->role && Auth::user()->role->name === 'Admin') {
            return redirect()->route('admin.dashboard');
        }

        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        $today = Carbon::today();

        // ── STATS UMUM ──────────────────────────────────────────────────────
        $totalObat     = Obat::count();
        $totalStok     = Stok::sum('jumlah');
        $totalCustomer = Customer::count();

        // ── PENDAPATAN HARI INI ─────────────────────────────────────────────
        $pendapatanHariIni = TransaksiObat::whereDate('created_at', $today)
            ->where('tipe', 'keluar')
            ->sum('total_harga');

        // ── JUMLAH TRANSAKSI HARI INI ───────────────────────────────────────
        $totalTransaksiHariIni = TransaksiObat::whereDate('created_at', $today)
            ->where('tipe', 'keluar')
            ->distinct('id_transaksi')
            ->count('id_transaksi');

        // ── RATA-RATA PESANAN (7 hari) ──────────────────────────────────────
        $rataRataPesanan = TransaksiObat::selectRaw(
                'DATE(created_at) as tgl, COUNT(DISTINCT id_transaksi) as cnt'
            )
            ->where('tipe', 'keluar')
            ->whereBetween('created_at', [$today->copy()->subDays(6)->startOfDay(), $today->copy()->endOfDay()])
            ->groupBy('tgl')
            ->get()
            ->avg('cnt') ?? 0;

        // ── OBAT KADALUARSA (≤ 30 hari) ────────────────────────────────────
        $kadaluarsa = Stok::with('obat')
            ->whereDate('tanggal_kadaluarsa', '<=', $today->copy()->addDays(30))
            ->get();
        $jumlahKadaluarsa = $kadaluarsa->count();

        // ── TOP 5 OBAT TERLARIS HARI INI ────────────────────────────────────
        $top5ObatTerlaris = DB::table('transaksi_obats as t')
            ->join('obats as o', 'o.id', '=', 't.obat_id')
            ->select('o.nama as obat', DB::raw('SUM(t.jumlah) as qty'), DB::raw('SUM(t.total_harga) as total'))
            ->where('t.tipe', 'keluar')
            ->where('t.apotek_id', app(\App\Services\ApotekContext::class)->getApotekId())
            ->whereDate('t.created_at', $today)
            ->groupBy('o.id', 'o.nama')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        // Obat terlaris #1 untuk card trend
        $obatTerlaris = $top5ObatTerlaris->first();

        // ── GRAFIK AKTIVITAS PENJUALAN HARI INI (per jam) ──────────────────
        $grafikHariIni = DB::table('transaksi_obats')
            ->selectRaw("EXTRACT(HOUR FROM created_at)::int as jam, SUM(total_harga) as total")
            ->where('tipe', 'keluar')
            ->where('apotek_id', app(\App\Services\ApotekContext::class)->getApotekId())
            ->whereDate('created_at', $today)
            ->groupByRaw("EXTRACT(HOUR FROM created_at)::int")
            ->orderBy('jam')
            ->get()
            ->keyBy('jam');

        $labelsJam  = [];
        $dataJam    = [];
        for ($h = 7; $h <= 21; $h++) {
            $labelsJam[] = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
            $dataJam[]   = isset($grafikHariIni[$h]) ? (float)$grafikHariIni[$h]->total : 0;
        }

        // ── RINCIAN PEMBAYARAN BY METODE ────────────────────────────────────
        $rincianPembayaran = DB::table('transaksi_obats as t')
            ->join('metode_pembayaran as mp', 'mp.id', '=', 't.metode_pembayaran_id')
            ->select('mp.nama as metode', DB::raw('COUNT(DISTINCT t.id_transaksi) as jumlah_transaksi'), DB::raw('SUM(t.total_harga) as total'))
            ->where('t.tipe', 'keluar')
            ->where('t.apotek_id', app(\App\Services\ApotekContext::class)->getApotekId())
            ->whereDate('t.created_at', $today)
            ->groupBy('mp.id', 'mp.nama')
            ->orderByDesc('total')
            ->get();

        // ── STOK MENIPIS ────────────────────────────────────────────────────
        $stokMenipis = Stok::with('obat')->where('jumlah', '<=', 10)->get();

        // ── DATA UNTUK MODAL & FILTER (legacy, dipertahankan) ───────────────
        $tanggalMulai = $request->tanggal_mulai
            ? Carbon::parse($request->tanggal_mulai)->startOfDay()
            : $today->copy()->subDays(7)->startOfDay();

        $tanggalSelesai = $request->tanggal_selesai
            ? Carbon::parse($request->tanggal_selesai)->endOfDay()
            : $today->copy()->endOfDay();

        $list['transaksi_hari_ini'] = TransaksiObat::whereDate('transaksi_obats.created_at', $today)
            ->select('transaksi_obats.*', 'obats.nama', 'metode_pembayaran.nama as nama_metode')
            ->join('metode_pembayaran', 'metode_pembayaran.id', 'transaksi_obats.metode_pembayaran_id')
            ->join('obats', 'obats.id', 'transaksi_obats.obat_id')
            ->get();

        $list['customers'] = Customer::all();
        $list['stoks']     = Stok::select('stoks.*', 'obats.nama as nama_obat', 'suppliers.nama as nama_supplier')
            ->join('suppliers', 'suppliers.id', 'stoks.supplier_id')
            ->join('obats', 'obats.id', 'stoks.obat_id')
            ->get();
        $list['obats'] = Obat::all();

        return view('dashboard.index', compact(
            'menus',
            'totalObat',
            'totalStok',
            'totalCustomer',
            'totalTransaksiHariIni',
            'pendapatanHariIni',
            'rataRataPesanan',
            'jumlahKadaluarsa',
            'kadaluarsa',
            'obatTerlaris',
            'top5ObatTerlaris',
            'labelsJam',
            'dataJam',
            'rincianPembayaran',
            'stokMenipis',
            'list',
            'tanggalMulai',
            'tanggalSelesai'
        ));
    }
}
