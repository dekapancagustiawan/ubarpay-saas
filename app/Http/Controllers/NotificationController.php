<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\InAppNotification;

class NotificationController extends Controller
{
    public function read($id)
    {
        $notification = InAppNotification::findOrFail($id);
        
        $notification->is_read = true;
        $notification->read_at = now();
        $notification->save();

        // Redirect to billing if it's a license notification, otherwise back
        if (\Str::contains(strtolower($notification->title), 'lisensi') || \Str::contains(strtolower($notification->title), 'pembayaran')) {
            return redirect()->route('billing.index')->with('success', 'Pemberitahuan dibaca: ' . $notification->title);
        }

        return redirect()->back()->with('success', 'Pemberitahuan ditandai sebagai dibaca.');
    }

    public function readAll()
    {
        InAppNotification::where('is_read', false)->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Semua pemberitahuan ditandai sebagai dibaca.');
    }
}
