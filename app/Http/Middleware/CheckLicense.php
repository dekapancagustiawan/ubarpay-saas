<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckLicense
{
    public function handle(Request $request, Closure $next)
    {
        $apotek = session('active_apotek');
        if (!$apotek && auth()->user()) {
            $apotek = auth()->user()->apoteks()->first();
        }

        if ($apotek) {
            $license = $apotek->licenses()->latest()->first();
            if ($license && $license->status === 'trial' && $license->trial_ends_at < now()) {
                
                // Allow specific routes
                $allowedRoutes = ['company-profile.edit', 'company-profile.update', 'laporan.*'];
                $currentRouteName = $request->route()->getName();
                
                $isAllowed = false;
                foreach ($allowedRoutes as $pattern) {
                    if (\Str::is($pattern, $currentRouteName)) {
                        $isAllowed = true;
                        break;
                    }
                }

                if (!$isAllowed) {
                    return redirect()->route('company-profile.edit')->with('error', 'Your trial has expired. Please upgrade to continue using operational modules.');
                }
            }
        }

        return $next($request);
    }
}
