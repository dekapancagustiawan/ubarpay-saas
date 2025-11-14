<?php

namespace App\Http\Controllers;

use App\Models\KategoriObat;
use App\Models\Obat;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ObatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Obat::with(['supplier', 'kategori']);
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        if ($request->search) {
            $query->where('nama', 'like', "%{$request->search}%")
                  ->orWhere('kode', 'like', "%{$request->search}%");
        }

        $obats = $query->paginate(10);
        return view('obat.index', compact('obats', 'menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Supplier::all();
        $kategori = KategoriObat::all();
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');
        return view('obat.create', compact('suppliers', 'kategori', 'menus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:obats',
            'nama' => 'required',
            'harga' => 'required|numeric',
        ]);

        $send = Obat::create($validated + [
            'supplier_id' => $request->supplier_id,
            'kategori_id' => $request->kategori_id,
            'jenis' => $request->jenis,
            'dosis' => $request->dosis,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect()->route('obat.index')->with('success', 'Obat berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Obat $obat)
    {
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        $suppliers = Supplier::all();
        $kategori = KategoriObat::all();
        return view('obat.edit', compact('obat', 'suppliers', 'kategori', 'menus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Obat $obat)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
        ]);

        $obat->update($validated + [
            'supplier_id' => $request->supplier_id,
            'jenis' => $request->jenis,
            'dosis' => $request->dosis,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Obat $obat)
    {
        $obat->delete();
        return back()->with('success', 'Data obat dihapus.');
    }
}
