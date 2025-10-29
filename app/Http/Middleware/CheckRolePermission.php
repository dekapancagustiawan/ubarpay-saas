<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRolePermission
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        if (!$user || !$user->role) {
            abort(403, 'Access denied');
        }

        $routeName = $request->route()->getName();

        // Cek apakah role user punya akses ke route menu tsb
        $allowedMenus = $user->role->menus->pluck('route')->filter()->toArray();
        // dd($user->role, $routeName, $allowedMenus);

        if (!in_array($routeName, $allowedMenus)) {
            abort(403, 'You do not have permission to access this resource.');
        }

        return $next($request);
    }
}
