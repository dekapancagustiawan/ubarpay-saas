<?php

namespace App\Http\Controllers;

use App\Models\KategoriObat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KategoriObatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        $kategori = KategoriObat::latest()->paginate(10);
        return view('kategori_obat.index', compact('kategori', 'menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        return view('kategori_obat.create', compact('menus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['nama' => 'required|unique:kategori_obats,nama']);
        KategoriObat::create($request->only('nama', 'deskripsi'));

        return redirect()->route('kategori-obat.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(KategoriObat $kategoriObat)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KategoriObat $kategoriObat)
    {
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        return view('kategori_obat.edit', compact('kategoriObat', 'menus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KategoriObat $kategoriObat)
    {
        $request->validate(['nama' => 'required|unique:kategori_obats,nama,' . $kategoriObat->id]);
        $kategoriObat->update($request->only('nama', 'deskripsi'));

        return redirect()->route('kategori-obat.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KategoriObat $kategoriObat)
    {
        $kategoriObat->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
