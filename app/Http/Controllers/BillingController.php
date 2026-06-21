<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\License;
use App\Models\Plan;
use App\Models\Setting;
use App\Models\InAppNotification;
use App\Services\ApotekContext;
use Carbon\Carbon;
use Illuminate\Support\Str;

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

        // Find active/draft invoice to display
        $activeInvoice = Payment::where('apotek_id', $apotek->id)
            ->whereIn('status', ['draft', 'pending'])
            ->first();

        // Get active subscription plans
        $plans = Plan::where('is_active', true)->orderBy('price')->get();

        // Get global settings
        $qrisImagePath = Setting::get('qris_image_path', 'assets/img/qris.png');
        $paymentInstructions = Setting::get('payment_instructions');

        $menus = auth()->user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        return view('billing.index', compact(
            'license', 'status', 'daysRemaining', 'endsAt', 
            'payments', 'activeInvoice', 'plans', 'qrisImagePath', 
            'paymentInstructions', 'menus'
        ));
    }

    public function selectPlan(Request $request)
    {
        $apotek = app(ApotekContext::class)->getApotek();
        if (!$apotek) {
            abort(404, 'Apotek not found');
        }

        $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $plan = Plan::findOrFail($request->plan_id);

        // Cancel existing draft/pending payments
        Payment::where('apotek_id', $apotek->id)
            ->whereIn('status', ['draft', 'pending'])
            ->update(['status' => 'cancelled']);

        // Generate invoice number: INV-YYYYMMDD-XXXX
        $dateStr = now()->format('Ymd');
        $randomStr = strtoupper(Str::random(4));
        $invoiceNumber = 'INV-' . $dateStr . '-' . $randomStr;

        // Find active/latest license
        $license = License::where('apotek_id', $apotek->id)->latest()->first();

        Payment::create([
            'apotek_id' => $apotek->id,
            'license_id' => $license ? $license->id : null,
            'plan_id' => $plan->id,
            'plan_name' => $plan->name, // Keep for compatibility
            'invoice_number' => $invoiceNumber,
            'amount' => $plan->price,
            'status' => 'draft',
            'payment_method' => 'QRIS',
        ]);

        return redirect()->route('billing.index')->with('success', 'Invoice #' . $invoiceNumber . ' berhasil dibuat. Silakan lakukan pembayaran.');
    }

    public function cancelInvoice($id)
    {
        $apotek = app(ApotekContext::class)->getApotek();
        if (!$apotek) {
            abort(404, 'Apotek not found');
        }

        $payment = Payment::where('apotek_id', $apotek->id)
            ->whereIn('status', ['draft', 'pending'])
            ->findOrFail($id);

        $payment->status = 'cancelled';
        $payment->save();

        return redirect()->route('billing.index')->with('success', 'Invoice #' . $payment->invoice_number . ' telah dibatalkan.');
    }

    public function pay(Request $request)
    {
        $apotek = app(ApotekContext::class)->getApotek();
        if (!$apotek) {
            abort(404, 'Apotek not found');
        }

        $request->validate([
            'payment_receipt' => 'required|image|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        // Find the active draft invoice
        $payment = Payment::where('apotek_id', $apotek->id)
            ->where('status', 'draft')
            ->first();

        if (!$payment) {
            return redirect()->route('billing.index')->with('error', 'Tidak ada invoice draft yang perlu dibayar.');
        }

        $receiptPath = null;
        if ($request->hasFile('payment_receipt')) {
            $file = $request->file('payment_receipt');
            $fileName = time() . '_receipt.' . $file->getClientOriginalExtension();
            $receiptPath = $file->storeAs('receipts', $fileName, 'public');
        }

        $payment->update([
            'status' => 'pending',
            'payment_receipt' => $receiptPath,
            'paid_requested_at' => now(),
        ]);

        // Send In-App Notification to apotek
        InAppNotification::create([
            'apotek_id' => $apotek->id,
            'title' => 'Pembayaran Dikirim',
            'message' => 'Konfirmasi pembayaran untuk Paket ' . $payment->plan_name . ' sebesar Rp ' . number_format($payment->amount, 0, ',', '.') . ' telah dikirim dan sedang menunggu verifikasi admin.',
        ]);

        return redirect()->route('billing.index')->with('success', 'Konfirmasi pembayaran berhasil dikirim. Menunggu verifikasi admin.');
    }
}
