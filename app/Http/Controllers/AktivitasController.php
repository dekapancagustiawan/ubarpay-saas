<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AktivitasController extends Controller
{
    public function index(Request $request)
    {
        $menus = Auth::user()->role->menus
            ->where('parent_id', null)
            ->where('is_active', true)
            ->sortBy('order');

        $user = Auth::user();

        // Jika role ID 1 (Super Admin), ambil semua log
        if ($user->role_id == 1) {
            $data = ActivityLog::with('user')
                ->latest()
                ->paginate(20);
        } else {
            // Selain itu, hanya log miliknya sendiri
            $data = ActivityLog::with('user')
                ->where('user_id', $user->id)
                ->latest()
                ->paginate(20);
        }

        return view('aktivitas.index', compact('data', 'user', 'menus'));
    }
}
