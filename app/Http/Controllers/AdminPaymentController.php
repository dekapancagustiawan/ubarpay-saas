<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\License;
use App\Models\Plan;
use App\Models\InAppNotification;
use Carbon\Carbon;

class AdminPaymentController extends Controller
{
    public function index()
    {
        $now = now();

        // Platform Admin needs to see all pending payments across all apoteks
        $pendingPayments = Payment::withoutGlobalScope('apotek')
            ->where('status', 'pending')
            ->with(['apotek.users', 'plan'])
            ->latest()
            ->get();

        // Get historical payments across all apoteks
        $historicalPayments = Payment::withoutGlobalScope('apotek')
            ->whereIn('status', ['approved', 'rejected', 'cancelled', 'draft'])
            ->with(['apotek.users', 'plan', 'approvedBy'])
            ->latest()
            ->get();

        // Calculate Subscription Approval Admin Panel counters
        $pendingCount = Payment::withoutGlobalScope('apotek')
            ->where('status', 'pending')
            ->count();

        $approvedToday = Payment::withoutGlobalScope('apotek')
            ->where('status', 'approved')
            ->whereDate('approved_at', now()->today())
            ->count();

        $rejectedToday = Payment::withoutGlobalScope('apotek')
            ->where('status', 'rejected')
            ->whereDate('updated_at', now()->today())
            ->count();

        $revenueThisMonth = Payment::withoutGlobalScope('apotek')
            ->where('status', 'approved')
            ->whereMonth('approved_at', $now->month)
            ->whereYear('approved_at', $now->year)
            ->sum('amount');

        $menus = auth()->user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        return view('admin.payments.index', compact(
            'pendingPayments', 'historicalPayments', 'pendingCount', 
            'approvedToday', 'rejectedToday', 'revenueThisMonth', 'menus'
        ));
    }

    public function approve($id)
    {
        $payment = Payment::withoutGlobalScope('apotek')->findOrFail($id);
        
        $payment->status = 'approved';
        $payment->approved_at = now();
        $payment->approved_by = auth()->id();

        // Retrieve latest license for this apotek
        $license = License::withoutGlobalScope('apotek')
            ->where('apotek_id', $payment->apotek_id)
            ->latest()
            ->first();

        // Calculate subscription extension dates dynamically using Plan's duration
        $durationDays = 30; // fallback default
        if ($payment->plan_id) {
            $plan = Plan::find($payment->plan_id);
            if ($plan) {
                $durationDays = $plan->duration_days;
            }
        }

        if ($license && $license->status === 'active' && $license->subscription_ends_at && $license->subscription_ends_at > now()) {
            $start = Carbon::parse($license->subscription_ends_at);
            $end = $start->copy()->addDays($durationDays);
        } else {
            $start = now();
            $end = now()->addDays($durationDays);
        }

        if (!$license) {
            $license = new License();
            $license->apotek_id = $payment->apotek_id;
        }

        $license->status = 'active';
        $license->plan_name = $payment->plan_name;
        $license->subscription_started_at = $start;
        $license->subscription_ends_at = $end;
        $license->save();

        $payment->license_id = $license->id;
        $payment->save();

        // Send In-App Notification to apotek
        InAppNotification::create([
            'apotek_id' => $payment->apotek_id,
            'title' => 'Pembayaran Disetujui',
            'message' => 'Pembayaran Anda sebesar Rp ' . number_format($payment->amount, 0, ',', '.') . ' untuk Paket ' . $payment->plan_name . ' telah disetujui. Lisensi aktif hingga ' . $end->format('d M Y H:i') . '.',
        ]);

        return redirect()->route('admin.payments.index')->with('success', 'Pembayaran berhasil disetujui. Lisensi apotek telah diaktifkan.');
    }

    public function reject(Request $request, $id)
    {
        $payment = Payment::withoutGlobalScope('apotek')->findOrFail($id);
        
        $payment->status = 'rejected';
        $payment->notes = $request->input('notes');
        $payment->save();

        // Send In-App Notification to apotek
        InAppNotification::create([
            'apotek_id' => $payment->apotek_id,
            'title' => 'Pembayaran Ditolak',
            'message' => 'Pembayaran Anda sebesar Rp ' . number_format($payment->amount, 0, ',', '.') . ' untuk Paket ' . $payment->plan_name . ' ditolak. ' . ($payment->notes ? 'Catatan admin: ' . $payment->notes : 'Silakan periksa kembali bukti transfer Anda atau hubungi admin.'),
        ]);

        return redirect()->route('admin.payments.index')->with('success', 'Pembayaran ditolak.');
    }
}
