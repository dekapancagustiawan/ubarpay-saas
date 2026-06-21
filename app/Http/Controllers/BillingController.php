<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\License;
use App\Services\ApotekContext;
use Carbon\Carbon;

class BillingController extends Controller
{
    public function index()
    {
        $apotek = app(ApotekContext::class)->getApotek();
        if (!$apotek) {
            abort(404, 'Apotek not found');
        }

        // Get latest license
        $license = License::where('apotek_id', $apotek->id)->latest()->first();

        // If no license, auto-create a 30-day trial
        if (!$license) {
            $license = License::create([
                'apotek_id' => $apotek->id,
                'status' => 'trial',
                'trial_started_at' => now(),
                'trial_ends_at' => now()->addDays(30),
            ]);
        }

        // Compute effective status and remaining days
        $status = $license->status;
        $endsAt = null;
        $daysRemaining = 0;

        if ($status === 'trial') {
            $endsAt = $license->trial_ends_at;
        } elseif ($status === 'active') {
            $endsAt = $license->subscription_ends_at;
        }

        if ($endsAt) {
            $endsAt = Carbon::parse($endsAt);
            if ($endsAt > now()) {
                $daysRemaining = now()->startOfDay()->diffInDays($endsAt->startOfDay());
            } else {
                $status = 'expired';
            }
        }

        // Get payment history
        $payments = Payment::where('apotek_id', $apotek->id)->latest()->get();

        $menus = auth()->user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        return view('billing.index', compact('license', 'status', 'daysRemaining', 'endsAt', 'payments', 'menus'));
    }

    public function pay(Request $request)
    {
        $apotek = app(ApotekContext::class)->getApotek();
        if (!$apotek) {
            abort(404, 'Apotek not found');
        }

        $request->validate([
            'plan_name' => 'required|string',
            'amount' => 'required|numeric',
            'payment_receipt' => 'required|image|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        $receiptPath = null;
        if ($request->hasFile('payment_receipt')) {
            $file = $request->file('payment_receipt');
            $fileName = time() . '_receipt.' . $file->getClientOriginalExtension();
            $receiptPath = $file->storeAs('receipts', $fileName, 'public');
        }

        // Find active license
        $license = License::where('apotek_id', $apotek->id)->latest()->first();

        Payment::create([
            'apotek_id' => $apotek->id,
            'license_id' => $license ? $license->id : null,
            'plan_name' => $request->plan_name,
            'amount' => $request->amount,
            'status' => 'pending',
            'payment_receipt' => $receiptPath,
            'payment_method' => 'QRIS',
        ]);

        return redirect()->route('billing.index')->with('success', 'Konfirmasi pembayaran berhasil dikirim. Menunggu verifikasi admin.');
    }
}
