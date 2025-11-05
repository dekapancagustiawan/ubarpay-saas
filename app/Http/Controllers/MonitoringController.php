<?php

namespace App\Http\Controllers;

use App\Models\Stok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MonitoringController extends Controller
{
    public function index()
    {
        $stokMenipis = Stok::with('obat')
            ->menipis()
            ->orderBy('jumlah')
            ->get();

        $stokKadaluarsa = Stok::with('obat')
            ->kadaluarsa()
            ->orderBy('tanggal_kadaluarsa')
            ->get();

        $stokAkanKadaluarsa = Stok::with('obat')
            ->akanKadaluarsa(30)
            ->orderBy('tanggal_kadaluarsa')
            ->get();
        
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        return view('monitoring.index', compact('menus', 'stokMenipis', 'stokKadaluarsa', 'stokAkanKadaluarsa'));
    }
}
