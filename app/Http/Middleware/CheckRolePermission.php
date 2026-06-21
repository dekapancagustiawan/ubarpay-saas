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

        // Admin bypasses all checks
        if ($user->role->name === 'Admin') {
            return $next($request);
        }

        $routeName = $request->route()->getName();

        // Always allowed routes for any authenticated user
        $alwaysAllowed = [
            'dashboard',
            'company-profile.edit',
            'company-profile.update',
            'company-profile.gallery.store',
            'company-profile.gallery.destroy',
            'company-profile.testimony.store',
            'company-profile.testimony.destroy',
            'user.setting',
            'user.update.setting',
            'billing.index',
            'billing.select-plan',
            'billing.cancel-invoice',
            'billing.pay',
            'notifications.read',
            'notifications.read-all'
        ];

        if (in_array($routeName, $alwaysAllowed)) {
            return $next($request);
        }

        // Check if role has access to this route
        $allowedMenus = $user->role->menus->pluck('route')->filter()->toArray();

        // If the route name exists in allowed menus, grant access
        if (!in_array($routeName, $allowedMenus)) {
            abort(403, 'You do not have permission to access this resource.');
        }

        return $next($request);
    }
}
