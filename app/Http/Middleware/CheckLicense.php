<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\ApotekContext;
use App\Models\License;
use Illuminate\Support\Str;

class CheckLicense
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Bypass if guest
        if (!auth()->check()) {
            return $next($request);
        }

        // 2. Platform Admin role bypasses all license checks
        $user = auth()->user();
        if ($user->role && $user->role->name === 'Admin') {
            return $next($request);
        }

        // 3. Resolve active apotek from ApotekContext
        $apotek = app(ApotekContext::class)->getApotek();
        if (!$apotek) {
            $apotek = $user->apoteks()->first();
        }

        if ($apotek) {
            // 4. Retrieve the latest license
            $license = License::where('apotek_id', $apotek->id)->latest()->first();

            // If no license exists, automatically create a 30-day trial
            if (!$license) {
                $license = License::create([
                    'apotek_id' => $apotek->id,
                    'status' => 'trial',
                    'trial_started_at' => now(),
                    'trial_ends_at' => now()->addDays(30),
                ]);
            }

            // 5. Determine effective status dynamically
            $status = $license->status;
            if ($status === 'trial' && $license->trial_ends_at < now()) {
                $status = 'expired';
            } elseif ($status === 'active' && $license->subscription_ends_at < now()) {
                $status = 'expired';
            }

            // 6. Check if route is explicitly allowed
            $currentRouteName = $request->route() ? $request->route()->getName() : '';

            // Common allowed routes: logout and billing routes
            $billingAndLogout = ['logout', 'billing.*'];
            foreach ($billingAndLogout as $pattern) {
                if (Str::is($pattern, $currentRouteName)) {
                    return $next($request);
                }
            }

            // If suspended: block everything except billing and logout (which was already allowed above)
            if ($status === 'suspended') {
                return redirect()->route('billing.index')->with('error', 'Akses diblokir. Lisensi apotek Anda ditangguhkan (suspended). Silakan hubungi admin atau lakukan pembayaran.');
            }

            // If expired: block operational routes.
            if ($status === 'expired') {
                // Allowed routes for expired status: Billing, Company Profile, Profile Settings, and logout.
                $allowedForExpired = [
                    'company-profile.edit',
                    'company-profile.update',
                    'company-profile.gallery.store',
                    'company-profile.gallery.destroy',
                    'company-profile.testimony.store',
                    'company-profile.testimony.destroy',
                    'user.setting',
                    'user.update.setting',
                ];

                $isAllowed = false;
                foreach ($allowedForExpired as $pattern) {
                    if (Str::is($pattern, $currentRouteName)) {
                        $isAllowed = true;
                        break;
                    }
                }

                if (!$isAllowed) {
                    return redirect()->route('billing.index')->with('error', 'Akses ke modul operasional diblokir karena lisensi Anda telah kedaluwarsa. Silakan lakukan pembayaran untuk mengaktifkan kembali.');
                }
            }
        }

        return $next($request);
    }
}
