<?php

namespace App\Http\Controllers;

use App\Helpers\TransaksiHelper;
use App\Models\Customer;
use App\Models\MetodePembayaran;
use App\Models\Obat;
use App\Models\Stok;
use App\Models\TransaksiObat;
use Carbon\Carbon;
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
        // $obats = Obat::with('stoks')->get();
        $stokObats = \App\Models\Stok::with(['obat', 'supplier'])
            ->where('jumlah', '>', 0)
            ->whereDate('tanggal_kadaluarsa', '>=', Carbon::today()) // belum kadaluarsa
            ->orderBy('obat_id')
            ->get();
        
        $metodePembayaran = MetodePembayaran::all();
        
        $obats = $stokObats->map(function ($stok) {
            return [
                'id'        => $stok->obat->id,
                'stok_id'   => $stok->id,
                'nama'      => $stok->obat->nama,
                'dosis'     => $stok->obat->dosis,
                'batch'     => $stok->batch,
                'stok'      => $stok->jumlah,
                'harga'     => $stok->obat->harga ?? 0,
                'kadaluarsa'=> $stok->tanggal_kadaluarsa ? $stok->tanggal_kadaluarsa->format('d-m-Y') : '-',
                'supplier'  => $stok->supplier->nama ?? '-',
            ];
        });

        $customers = Customer::get();
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');
        return view('stok.new_create', compact('obats', 'metodePembayaran', 'menus', 'customers'));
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
            'harga_satuan' => $request->harga_beli,
            'total_harga' => $request->harga_beli*$request->jumlah,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('stok.index')->with('success', 'Stok obat berhasil ditambahkan / diperbarui!');
    }

    // public function storeKeluar(Request $request)
    // {
    //     $items = json_decode($request->items_json, true);
    //     $totalHarga = 0;
    //     $transaksiList = [];

    //     foreach ($items as $item) {
    //         if (!$item['obat_id'] || !$item['stok_id'] || !$item['jumlah']) continue;

    //         $stok = Stok::find($item['stok_id']);
    //         $obat = Obat::find($item['obat_id']);

    //         if (!$stok || !$obat) continue;
    //         if ($stok->jumlah < $item['jumlah']) {
    //             return back()->withErrors(['stok' => 'Stok tidak cukup untuk salah satu item.'])->withInput();
    //         }

    //         // Kurangi stok
    //         $stok->decrement('jumlah', $item['jumlah']);

    //         // Hitung subtotal
    //         $subtotal = $obat->harga * $item['jumlah'];
    //         $totalHarga += $subtotal;

    //         // Simpan transaksi
    //         $transaksi = TransaksiObat::create([
    //             'obat_id' => $item['obat_id'],
    //             'stok_id' => $item['stok_id'],
    //             'customer_id' => $request->customer_id,
    //             'tipe' => 'keluar',
    //             'jumlah' => $item['jumlah'],
    //             'harga_satuan' => $obat->harga,
    //             'total_harga' => $subtotal,
    //             'keterangan' => 'Penjualan multi-item',
    //             'user_id' => auth()->id(),
    //         ]);

    //         $transaksiList[] = $transaksi;
    //     }

    //     // 🔹 Simpan ID transaksi utama untuk struk
    //     session(['transaksi_pdf_ids' => array_column($transaksiList, 'id')]);

    //     return redirect()->route('stok.index')->with([
    //         'success' => 'Transaksi berhasil disimpan!',
    //         'print_url' => route('transaksi-obat.cetak') . '?t=' . time(),
    //     ]);


    // }

    public function storeKeluar(Request $request)
    {
        $items = json_decode($request->items_json, true);
        if (!$items || count($items) === 0) {
            return back()->withErrors(['items' => 'Tidak ada item yang dikirim.']);
        }

        $totalHarga = 0;
        $transaksiList = [];

        if (!$request->customer_id) {
            $customer = Customer::create([
                'nama' => $request->customer_nama,
                'no_telp' => $request->customer_telp,
                'alamat' => $request->customer_alamat,
                'email' => '-',
            ]);
            $customerId = $customer->id;
        } else {
            $customerId = $request->customer_id;
        }
        $transaksi_id = TransaksiHelper::createIDTransasksi($customerId);

        foreach ($items as $item) {
            if (empty($item['id']) || empty($item['stok_id']) || empty($item['jumlah'])) {
                continue;
            }

            $stok = Stok::find($item['stok_id']);
            $obat = Obat::find($item['id']);

            if (!$stok || !$obat) continue;
            if ($stok->jumlah < $item['jumlah']) {
                return back()->withErrors(['stok' => "Stok tidak cukup untuk {$obat->nama} batch {$stok->batch}."]);
            }

            // Kurangi stok
            $stok->decrement('jumlah', $item['jumlah']);

            // Hitung subtotal
            $subtotal = $obat->harga * $item['jumlah'];
            $totalHarga += $subtotal;

            // Simpan transaksi
            $transaksi = TransaksiObat::create([
                'obat_id' => $obat->id,
                'stok_id' => $stok->id,
                'customer_id' => $customerId,
                'tipe' => 'keluar',
                'jumlah' => $item['jumlah'],
                'harga_satuan' => $obat->harga,
                'total_harga' => $subtotal,
                'keterangan' => 'Penjualan multi-item',
                'user_id' => auth()->id(),
                'metode_pembayaran_id' => $request->metode_pembayaran_id,
                'no_kartu' => $request->no_kartu,
                'status' => 'selesai',
                'id_transaksi' => $transaksi_id
            ]);

            $transaksiList[] = $transaksi;
        }

        // 🔹 Simpan data transaksi terakhir ke session agar bisa dicetak
        session([
            'transaksi_pdf_ids' => collect($transaksiList)->pluck('id')->toArray(),
            'transaksi_total' => $totalHarga,
        ]);

        // Redirect dan sertakan print_url untuk window.open()
        return redirect()->route('transaksi.index')->with([
            'success' => 'Transaksi berhasil disimpan!',
            'print_url' => route('transaksi-obat.cetak') . '?t=' . time(),
        ]);
    }

    // public function cetak()
    // {
    //     $ids = session('transaksi_pdf_ids', []);
    //     $transaksi = TransaksiObat::with(['obat', 'customer', 'metodePembayaran'])
    //         ->whereIn('id', $ids)
    //         ->get();

    //     if ($transaksi->isEmpty()) {
    //         return redirect()->route('transaksi-obat.index')->with('error', 'Tidak ada transaksi untuk dicetak.');
    //     }

    //     $pdf = PDF::loadView('transaksi_obat.struk', [
    //         'transaksi' => $transaksi,
    //         'total' => $transaksi->sum('total_harga'),
    //         'tanggal' => now()->format('d/m/Y H:i'),
    //     ]);

    //     $customPaper = [0, 0, 226, 600 + ($transaksi->count() * 50)];
    //     $pdf->setPaper($customPaper);

    //     return $pdf->stream('struk-penjualan.pdf');
    // }

    public function cetak(Request $request)
    {
        if ($request->ids) {
            $ids = explode(',', $request->ids);
        } else {
            $ids = session('transaksi_pdf_ids', []);
        }

        $transaksi = TransaksiObat::with(['obat', 'customer', 'metodePembayaran'])
            ->whereIn('id', $ids)
            ->get();

        if ($transaksi->isEmpty()) {
            return redirect()->route('transaksi-obat.index')->with('error', 'Tidak ada transaksi untuk dicetak.');
        }

        // Hitung total diskon item
        $diskonItemTotal = $transaksi->sum(function ($t) {
            // Jika pakai diskon nominal
            if ($t->diskon_nominal) {
                return $t->diskon_nominal * $t->jumlah;
            }

            // Jika pakai diskon persen
            if ($t->diskon_persen) {
                return ($t->harga_satuan * $t->jumlah) * ($t->diskon_persen / 100);
            }

            return 0;
        });

        // Diskon total transaksi (jika ada)
        $diskonTotal = $transaksi->first()->diskon_total ?? 0;

        // Grand total setelah diskon
        $total = $transaksi->sum('total_harga');
        $grandTotal = $total - $diskonItemTotal - $diskonTotal;

        // Dynamic height
        $height = 400 + ($transaksi->count() * 60);

        $pdf = PDF::loadView('transaksi_obat.struk', [
            'transaksi' => $transaksi,
            'tanggal'   => now()->format('d/m/Y H:i'),
            'total'     => $total,
            'diskon_item' => $diskonItemTotal,
            'diskon_total' => $diskonTotal,
            'grand_total' => $grandTotal,
            'apotek' => [
                'nama'    => 'Apotek Sehat Selalu',
                'alamat'  => 'Jl. Merdeka No. 27, Jakarta',
                'telp'    => '0812-3456-7890',
            ]
        ]);

        $pdf->setPaper([0, 0, 226, $height]);

        return $pdf->stream('struk-penjualan.pdf');
}


}
