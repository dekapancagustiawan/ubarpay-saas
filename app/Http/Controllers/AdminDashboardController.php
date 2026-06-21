<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Apotek;
use App\Models\License;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\InAppNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $now = now();
        $today = Carbon::today();
        $startOfMonth = now()->startOfMonth();

        // 1. Calculate Widgets Statistics (bypassing global apotek scopes)
        $totalApoteks = Apotek::count();

        $activeSubscriptions = License::withoutGlobalScope('apotek')
            ->where('status', 'active')
            ->where('subscription_ends_at', '>=', $now)
            ->count();

        $trialUsers = License::withoutGlobalScope('apotek')
            ->where('status', 'trial')
            ->where('trial_ends_at', '>=', $now)
            ->count();

        $expiredSubscriptions = License::withoutGlobalScope('apotek')
            ->where(function ($q) use ($now) {
                $q->where('status', 'expired')
                  ->orWhere(function ($sq) use ($now) {
                      $sq->where('status', 'trial')->where('trial_ends_at', '<', $now);
                  })
                  ->orWhere(function ($sq) use ($now) {
                      $sq->where('status', 'active')->where('subscription_ends_at', '<', $now);
                  });
            })
            ->count();

        $pendingPayments = Payment::withoutGlobalScope('apotek')
            ->where('status', 'pending')
            ->count();

        $revenueThisMonth = Payment::withoutGlobalScope('apotek')
            ->where('status', 'approved')
            ->whereMonth('approved_at', $now->month)
            ->whereYear('approved_at', $now->year)
            ->sum('amount');

        $newRegistrationsToday = Apotek::whereDate('created_at', $today)->count();

        $newRegistrationsThisMonth = Apotek::whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->count();

        // 2. Fetch Apoteks with Filters
        $query = Apotek::query();

        // Filter: Search (Apotek Name, Owner Name, Owner Email)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('users', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter: Registration Date
        if ($request->filled('registration_date')) {
            $query->whereDate('created_at', $request->input('registration_date'));
        }

        // Filter by License details (Status, Plan, Trial End Date)
        if ($request->filled('status') || $request->filled('plan') || $request->filled('trial_end_date')) {
            $query->whereHas('licenses', function ($lq) use ($request, $now) {
                $lq->withoutGlobalScope('apotek');
                
                if ($request->filled('status')) {
                    $status = $request->input('status');
                    if ($status === 'expired') {
                        $lq->where(function ($eq) use ($now) {
                            $eq->where('status', 'expired')
                               ->orWhere(function ($sq) use ($now) {
                                   $sq->where('status', 'trial')->where('trial_ends_at', '<', $now);
                               })
                               ->orWhere(function ($sq) use ($now) {
                                   $sq->where('status', 'active')->where('subscription_ends_at', '<', $now);
                               });
                        });
                    } elseif ($status === 'active') {
                        $lq->where('status', 'active')->where('subscription_ends_at', '>=', $now);
                    } elseif ($status === 'trial') {
                        $lq->where('status', 'trial')->where('trial_ends_at', '>=', $now);
                    } else {
                        $lq->where('status', $status);
                    }
                }
                
                if ($request->filled('plan')) {
                    $lq->where('plan_name', $request->input('plan'));
                }
                
                if ($request->filled('trial_end_date')) {
                    $lq->whereDate('trial_ends_at', $request->input('trial_end_date'));
                }
            });
        }

        $apoteks = $query->latest()->paginate(10);

        // Map dynamic license state and last login for display safely
        $apoteks->getCollection()->transform(function ($apotek) use ($now) {
            // Find owner user
            $owner = $apotek->users()->wherePivot('role', 'owner')->first() ?: $apotek->users()->first();
            $apotek->owner_name = $owner ? $owner->name : 'Tidak Ada Owner';
            $apotek->owner_email = $owner ? $owner->email : '—';
            $apotek->owner_last_login = $owner && $owner->last_login_at ? $owner->last_login_at->format('d M Y H:i') : 'Belum Pernah Login';

            // Find latest license
            $license = License::withoutGlobalScope('apotek')
                ->where('apotek_id', $apotek->id)
                ->latest()
                ->first();

            $effectiveStatus = 'trial';
            $currentPlan = 'Trial Onboarding';
            $trialEnds = '—';
            $subEnds = '—';

            if ($license) {
                $effectiveStatus = $license->status;
                if ($effectiveStatus === 'trial' && $license->trial_ends_at < $now) {
                    $effectiveStatus = 'expired';
                } elseif ($effectiveStatus === 'active' && $license->subscription_ends_at < $now) {
                    $effectiveStatus = 'expired';
                }

                $currentPlan = $license->plan_name ?: 'Trial';
                $trialEnds = $license->trial_ends_at ? $license->trial_ends_at->format('d M Y') : '—';
                $subEnds = $license->subscription_ends_at ? $license->subscription_ends_at->format('d M Y') : '—';
            }

            $apotek->license_status = $effectiveStatus;
            $apotek->current_plan = $currentPlan;
            $apotek->trial_ends_at_label = $trialEnds;
            $apotek->subscription_ends_at_label = $subEnds;

            return $apotek;
        });

        // Get unique active plans for dropdown
        $plansList = Plan::where('is_active', true)->pluck('name')->toArray();

        $menus = auth()->user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        return view('admin.dashboard.index', compact(
            'totalApoteks', 'activeSubscriptions', 'trialUsers', 'expiredSubscriptions', 
            'pendingPayments', 'revenueThisMonth', 'newRegistrationsToday', 'newRegistrationsThisMonth',
            'apoteks', 'plansList', 'menus'
        ));
    }

    public function toggleStatus($id)
    {
        $apotek = Apotek::findOrFail($id);
        $license = License::withoutGlobalScope('apotek')
            ->where('apotek_id', $apotek->id)
            ->latest()
            ->first();

        if ($license) {
            if ($license->status === 'suspended') {
                // Unsuspend
                if ($license->subscription_ends_at && $license->subscription_ends_at > now()) {
                    $license->status = 'active';
                } elseif ($license->trial_ends_at && $license->trial_ends_at > now()) {
                    $license->status = 'trial';
                } else {
                    $license->status = 'expired';
                }
                $message = 'Lisensi apotek berhasil diaktifkan kembali.';
            } else {
                // Suspend
                $license->status = 'suspended';
                $message = 'Lisensi apotek berhasil ditangguhkan (suspended).';
            }
            $license->save();

            // Send In-App Notification to apotek
            InAppNotification::create([
                'apotek_id' => $apotek->id,
                'title' => $license->status === 'suspended' ? 'Lisensi Ditangguhkan' : 'Lisensi Diaktifkan Kembali',
                'message' => $license->status === 'suspended' 
                    ? 'Lisensi apotek Anda telah ditangguhkan oleh administrator. Silakan hubungi admin untuk info lebih lanjut.'
                    : 'Lisensi apotek Anda telah diaktifkan kembali oleh administrator.',
            ]);

            return back()->with('success', $message);
        }

        return back()->with('error', 'Lisensi tidak ditemukan.');
    }
}
