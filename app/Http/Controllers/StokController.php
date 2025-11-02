<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Obat;
use App\Models\Stok;
use App\Models\TransaksiObat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF;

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
        $customers = Customer::get();
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');
        return view('stok.create_keluar', compact('obats', 'menus', 'customers'));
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
        $items = json_decode($request->items_json, true);
        $totalHarga = 0;
        $transaksiList = [];

        foreach ($items as $item) {
            if (!$item['obat_id'] || !$item['stok_id'] || !$item['jumlah']) continue;

            $stok = Stok::find($item['stok_id']);
            $obat = Obat::find($item['obat_id']);

            if (!$stok || !$obat) continue;
            if ($stok->jumlah < $item['jumlah']) {
                return back()->withErrors(['stok' => 'Stok tidak cukup untuk salah satu item.'])->withInput();
            }

            // Kurangi stok
            $stok->decrement('jumlah', $item['jumlah']);

            // Hitung subtotal
            $subtotal = $obat->harga * $item['jumlah'];
            $totalHarga += $subtotal;

            // Simpan transaksi
            $transaksi = TransaksiObat::create([
                'obat_id' => $item['obat_id'],
                'stok_id' => $item['stok_id'],
                'customer_id' => $request->customer_id,
                'tipe' => 'keluar',
                'jumlah' => $item['jumlah'],
                'harga_satuan' => $obat->harga,
                'total_harga' => $subtotal,
                'keterangan' => 'Penjualan multi-item',
                'user_id' => auth()->id(),
            ]);

            $transaksiList[] = $transaksi;
        }

        // 🔹 Simpan ID transaksi utama untuk struk
        session(['transaksi_pdf_ids' => array_column($transaksiList, 'id')]);

        return redirect()->route('stok.index')->with([
            'success' => 'Transaksi berhasil disimpan!',
            'print_url' => route('transaksi-obat.cetak') . '?t=' . time(),
        ]);


    }

    public function cetak()
    {
        $ids = session('transaksi_pdf_ids', []);
        $transaksi = TransaksiObat::with(['obat', 'customer'])
            ->whereIn('id', $ids)
            ->get();

        if ($transaksi->isEmpty()) {
            return redirect()->route('transaksi-obat.index')->with('error', 'Tidak ada transaksi untuk dicetak.');
        }

        $pdf = PDF::loadView('transaksi_obat.struk', [
            'transaksi' => $transaksi,
            'total' => $transaksi->sum('total_harga'),
            'tanggal' => now()->format('d/m/Y H:i'),
        ]);

        return $pdf->stream('struk-penjualan.pdf');
    }
}
