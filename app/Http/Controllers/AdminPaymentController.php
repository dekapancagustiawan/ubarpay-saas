<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\License;
use App\Models\InAppNotification;
use Carbon\Carbon;

class AdminPaymentController extends Controller
{
    public function index()
    {
        // Platform Admin needs to see all pending payments across all apoteks
        $pendingPayments = Payment::withoutGlobalScope('apotek')
            ->where('status', 'pending')
            ->with('apotek')
            ->latest()
            ->get();

        $menus = auth()->user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        return view('admin.payments.index', compact('pendingPayments', 'menus'));
    }

    public function approve($id)
    {
        $payment = Payment::withoutGlobalScope('apotek')->findOrFail($id);
        
        $payment->status = 'approved';

        // Retrieve latest license for this apotek
        $license = License::withoutGlobalScope('apotek')
            ->where('apotek_id', $payment->apotek_id)
            ->latest()
            ->first();

        // Calculate subscription extension dates
        if ($license && $license->status === 'active' && $license->subscription_ends_at && $license->subscription_ends_at > now()) {
            $start = Carbon::parse($license->subscription_ends_at);
            $end = $start->copy()->addDays(30);
        } else {
            $start = now();
            $end = now()->addDays(30);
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
            'message' => 'Pembayaran Anda sebesar Rp ' . number_format($payment->amount, 0, ',', '.') . ' untuk Paket Standard Plan telah disetujui. Lisensi aktif hingga ' . $end->format('d M Y H:i') . '.',
        ]);

        return redirect()->route('admin.payments.index')->with('success', 'Pembayaran berhasil disetujui. Lisensi apotek telah diaktifkan.');
    }

    public function reject(Request $request, $id)
    {
        $payment = Payment::withoutGlobalScope('apotek')->findOrFail($id);
        
        $payment->status = 'rejected';
        $payment->save();

        // Send In-App Notification to apotek
        InAppNotification::create([
            'apotek_id' => $payment->apotek_id,
            'title' => 'Pembayaran Ditolak',
            'message' => 'Pembayaran Anda sebesar Rp ' . number_format($payment->amount, 0, ',', '.') . ' untuk Paket Standard Plan ditolak. Silakan periksa kembali bukti transfer Anda atau hubungi admin.',
        ]);

        return redirect()->route('admin.payments.index')->with('success', 'Pembayaran ditolak.');
    }
}
