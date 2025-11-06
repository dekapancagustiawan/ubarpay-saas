<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Obat;
use App\Models\Stok;
use App\Models\TransaksiObat;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        $totalObat = Obat::count();
        $totalStok = Stok::sum('jumlah');
        $totalCustomer = Customer::count();
        $totalTransaksiHariIni = TransaksiObat::whereDate('created_at', Carbon::today())->count();

        // Notifikasi stok menipis
        $stokMenipis = Stok::with('obat')
            ->where('jumlah', '<=', 10)
            ->get();

        // Notifikasi kadaluarsa
        $kadaluarsa = Stok::with('obat')
            ->whereDate('tanggal_kadaluarsa', '<=', Carbon::today()->addDays(30))
            ->get();

        // Grafik penjualan 7 hari terakhir
        $penjualanHarian = TransaksiObat::select(
            DB::raw('DATE(created_at) as tanggal'),
            DB::raw('SUM(total_harga) as total')
        )
        ->where('tipe', 'keluar')
        ->where('created_at', '>=', Carbon::today()->subDays(7))
        ->groupBy('tanggal')
        ->orderBy('tanggal', 'ASC')
        ->get();

        return view('dashboard.index', compact(
            'totalObat',
            'totalStok',
            'totalCustomer',
            'totalTransaksiHariIni',
            'stokMenipis',
            'kadaluarsa',
            'penjualanHarian',
            'menus'
        ));
    }
}
