<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\StokLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StokController extends Controller
{
    public function index()
    {
        $logs = StokLog::with('obat')->latest()->paginate(10);
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');
        return view('stok.index', compact('logs', 'menus'));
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
        $obats = Obat::all();
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');
        return view('stok.create_keluar', compact('obats', 'menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'obat_id' => 'required|exists:obats,id',
            'tipe' => 'required|in:masuk,keluar',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        $obat = Obat::findOrFail($request->obat_id);

        if ($request->tipe == 'keluar' && $obat->stok < $request->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        // Update stok obat
        if ($request->tipe == 'masuk') {
            $obat->increment('stok', $request->jumlah);
        } else {
            $obat->decrement('stok', $request->jumlah);
        }

        // Simpan log
        StokLog::create([
            'obat_id' => $obat->id,
            'tipe' => $request->tipe,
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('stok.index')->with('success', 'Data stok berhasil diperbarui.');
    }
}
