<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\ApotekContext;

class SetActiveApotek
{
    protected ApotekContext $context;

    public function __construct(ApotekContext $context)
    {
        $this->context = $context;
    }

    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $activeApotekId = session('active_apotek_id');
            $activeApotek = null;

            if ($activeApotekId) {
                // Verify that the user belongs to the requested apotek
                $activeApotek = $user->apoteks()->where('apoteks.id', $activeApotekId)->first();
            }

            // Fallback to the first apotek the user is associated with
            if (!$activeApotek) {
                $activeApotek = $user->apoteks()->first();
                if ($activeApotek) {
                    session(['active_apotek_id' => $activeApotek->id]);
                }
            }

            if ($activeApotek) {
                $this->context->setApotek($activeApotek);
            }
        }

        return $next($request);
    }
}
