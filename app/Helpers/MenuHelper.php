<?php

namespace App\Helpers;

use App\Models\Menu;
use Illuminate\Support\Facades\Auth;

class MenuHelper
{
    public static function getMenu()
    {
        $user = Auth::user();
        if (!$user || !$user->role) return collect();

        return $user->role->menus()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('order')
            ->with(['children' => function ($q) {
                $q->where('is_active', true)->orderBy('order');
            }])
            ->get();
    }
}
