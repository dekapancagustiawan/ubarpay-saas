<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Plan;
use App\Models\Setting;

class AdminPlanController extends Controller
{
    public function index()
    {
        $plans = Plan::orderBy('price')->get();
        $qrisImagePath = Setting::get('qris_image_path', 'assets/img/qris.png');
        $paymentInstructions = Setting::get('payment_instructions', '');

        $menus = auth()->user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        return view('admin.plans.index', compact('plans', 'qrisImagePath', 'paymentInstructions', 'menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
        ]);

        Plan::create([
            'name' => $request->name,
            'price' => $request->price,
            'duration_days' => $request->duration_days,
            'is_active' => true,
        ]);

        return redirect()->route('admin.plans.index')->with('success', 'Paket langganan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'is_active' => 'required|boolean',
        ]);

        $plan = Plan::findOrFail($id);
        $plan->update([
            'name' => $request->name,
            'price' => $request->price,
            'duration_days' => $request->duration_days,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.plans.index')->with('success', 'Paket langganan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $plan = Plan::findOrFail($id);
        $plan->delete();

        return redirect()->route('admin.plans.index')->with('success', 'Paket langganan berhasil dihapus.');
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'payment_instructions' => 'required|string',
            'qris_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        Setting::set('payment_instructions', $request->payment_instructions);

        if ($request->hasFile('qris_image')) {
            $file = $request->file('qris_image');
            $fileName = 'qris_global.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('settings', $fileName, 'public');
            Setting::set('qris_image_path', $path);
        }

        return redirect()->route('admin.plans.index')->with('success', 'Pengaturan QRIS & Instruksi Pembayaran berhasil diperbarui.');
    }
}
