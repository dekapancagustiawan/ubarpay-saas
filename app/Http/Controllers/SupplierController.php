<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::orderBy('nama')->paginate(10);
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        return view('supplier.index', compact('suppliers', 'menus'));
    }

    public function create()
    {
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        return view('supplier.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        Supplier::create([
            'nama' => $request->nama,
            'telepon' => $request->telepon,
            'alamat' => $request->alamat,
            'email' => $request->email,
        ]);

        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function edit(Supplier $supplier)
    {
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        return view('supplier.edit', compact('supplier', 'menus'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $supplier->update([
            'nama' => $request->nama,
            'telepon' => $request->telepon,
            'alamat' => $request->alamat,
            'email' => $request->email,
        ]);

        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('supplier.index')->with('success', 'Supplier berhasil dihapus.');
    }
}
