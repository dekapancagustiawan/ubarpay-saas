<?php

namespace App\Http\Controllers;

use App\Models\Customer;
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
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');
        $queryTransaksi = TransaksiObat::whereDate('transaksi_obats.created_at', Carbon::today());
        $totalObat = Obat::count();
        $totalStok = Stok::sum('jumlah');
        $totalCustomer = Customer::count();
        $totalTransaksiHariIni = $queryTransaksi->count();
        $list['transaksi_hari_ini'] = $queryTransaksi->select('transaksi_obats.*', 'obats.nama', 'metode_pembayaran.nama as nama_metode')->join('metode_pembayaran', 'metode_pembayaran.id', 'transaksi_obats.metode_pembayaran_id')->join('obats', 'obats.id', 'transaksi_obats.obat_id')->get();
        $list['customers'] = Customer::get();
        $list['stoks'] = Stok::select('stoks.*', 'obats.nama as nama_obat', 'suppliers.nama as nama_supplier')->join('suppliers', 'suppliers.id', 'stoks.supplier_id')->join('obats', 'obats.id', 'stoks.obat_id')->get();
        $list['obats'] = Obat::get();
        // Notifikasi stok menipis
        $stokMenipis = Stok::with('obat')->where('jumlah', '<=', 10)->get();

        // Notifikasi kadaluarsa
        $kadaluarsa = Stok::with('obat')->whereDate('tanggal_kadaluarsa', '<=', Carbon::today()->addDays(30))->get();

        $tanggalMulai = $request->tanggal_mulai
            ? Carbon::parse($request->tanggal_mulai)->startOfDay()
            : Carbon::today()->subDays(7)->startOfDay();

        $tanggalSelesai = $request->tanggal_selesai
            ? Carbon::parse($request->tanggal_selesai)->endOfDay()
            : Carbon::today()->endOfDay();

        // Grafik penjualan
        $penjualanHarian = TransaksiObat::getGrafikPenjualanHarian($tanggalMulai, $tanggalSelesai);

        // ---- GRAFIK PEMBELIAN ----
        $pembelianHarian = TransaksiObat::getGrafikPembelianHarian($tanggalMulai, $tanggalSelesai);

        // harian
        $harian = TransaksiObat::getHarian($tanggalMulai, $tanggalSelesai);
        $labelsHarian = $harian->pluck('tanggal');
        $dataHarian = $harian->pluck('total');

        // 2. Pendapatan Bulanan (12 bulan)
        $bulanan = TransaksiObat::getBulanan();
        $labelsBulanan = $bulanan->pluck('bulan');
        $dataBulanan = $bulanan->pluck('total');

        // 3. Pendapatan Per Obat (Top 5)
        $perObat = TransaksiObat::getPerObat();
        $labelsObat = $perObat->pluck('obat');
        $dataObat = $perObat->pluck('total');


        return view('dashboard.index', compact(
            'totalObat',
            'totalStok',
            'totalCustomer',
            'totalTransaksiHariIni',
            'stokMenipis',
            'kadaluarsa',
            'penjualanHarian',
            'pembelianHarian',
            'tanggalMulai',
            'tanggalSelesai',
            'menus',
            'list',
            'labelsHarian', 'dataHarian',
            'labelsBulanan', 'dataBulanan',
            'labelsObat', 'dataObat'
        ));
    }
}
