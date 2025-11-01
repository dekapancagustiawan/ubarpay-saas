<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Obat;
use App\Models\Stok;
use App\Models\TransaksiObat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StokController extends Controller
{
    public function index()
    {
        $stoks = Stok::with('obat')->orderBy('tanggal_kadaluarsa')->paginate(10);
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');
        return view('stok.index', compact('stoks', 'menus'));
    }

    public function createMasuk()
    {
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');
        $obats = Obat::all();
        return view('stok.create_masuk', compact('obats', 'menus'));
    }

    public function createKeluar()
    {
        $obats = Obat::with('stoks')->get();
        $customer = Customer::get();
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');
        return view('stok.create_keluar', compact('obats', 'menus', 'customer'));
    }

    public function storeMasuk(Request $request)
    {
        $request->validate([
            'obat_id' => 'required|exists:obats,id',
            'batch' => 'required|string',
            'tanggal_kadaluarsa' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'harga_beli' => 'nullable|numeric',
            'keterangan' => 'nullable|string'
        ]);

        $stok = Stok::where('obat_id', $request->obat_id)
            ->where('batch', $request->batch)
            ->where('tanggal_kadaluarsa', $request->tanggal_kadaluarsa)
            ->first();

        if ($stok) {
            // update existing batch
            $stok->increment('jumlah', $request->jumlah);
        } else {
            // create new batch
            $stok = Stok::create([
                'obat_id' => $request->obat_id,
                'batch' => $request->batch,
                'tanggal_kadaluarsa' => $request->tanggal_kadaluarsa,
                'jumlah' => $request->jumlah,
                'harga_beli' => $request->harga_beli,
            ]);
        }

        // log transaksi
        TransaksiObat::create([
            'obat_id' => $request->obat_id,
            'stok_id' => $stok->id,
            'tipe' => 'masuk',
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('stok.index')->with('success', 'Stok obat berhasil ditambahkan / diperbarui!');
    }

    public function storeKeluar(Request $request)
    {
        $request->validate([
            'obat_id' => 'required|exists:obats,id',
            'stok_id' => 'required|exists:stoks,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string'
        ]);

        $stok = Stok::findOrFail($request->stok_id);

        if ($stok->jumlah < $request->jumlah) {
            return back()->withInput()->with('error', 'Stok tidak mencukupi untuk batch ini!');
        }

        // kurangi stok
        $stok->decrement('jumlah', $request->jumlah);

        // log transaksi
        TransaksiObat::create([
            'obat_id' => $request->obat_id,
            'stok_id' => $stok->id,
            'tipe' => 'keluar',
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan,
            'customer_id' => $request->customer_id,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('stok.index')->with('success', 'Stok obat keluar berhasil tercatat!');
    }
}
