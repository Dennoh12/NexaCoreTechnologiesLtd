<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->customNotifications()->latest()->paginate(20);
        auth()->user()->customNotifications()->where('is_read', false)->update(['is_read' => true]);
        return view('admin.notifications.index', compact('notifications'));
    }

    public function markRead(int $id)
    {
        auth()->user()->customNotifications()->findOrFail($id)->update(['is_read' => true]);
        return back();
    }

    public function markAllRead()
    {
        auth()->user()->customNotifications()->where('is_read', false)->update(['is_read' => true]);
        return back()->with('success', 'All notifications marked as read.');
    }
}
