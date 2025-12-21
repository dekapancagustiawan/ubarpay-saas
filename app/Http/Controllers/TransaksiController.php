<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\TransaksiObat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function index()
    {
        $datas = TransaksiObat::getTransaksi();

        return view('transaksi_obat.index', compact('datas'));
    }

    public function detail($id_transaksi)
    {
        $items = TransaksiObat::getById($id_transaksi);

        if ($items->isEmpty()) {
            abort(404, 'Transaksi tidak ditemukan');
        }

        return view('transaksi_obat.detail', compact('items'));
    }

}
