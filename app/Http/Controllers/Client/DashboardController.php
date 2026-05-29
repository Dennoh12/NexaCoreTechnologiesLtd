<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user     = auth()->user();
        $projects = $user->projects()->with('milestones')->latest()->take(5)->get();

        $stats = [
            'active_projects'   => $user->projects()->whereIn('status', ['pending', 'in_progress', 'review'])->count(),
            'pending_invoices'  => $user->invoices()->where('status', 'unpaid')->count(),
            'unread_messages'   => \App\Models\Message::where('receiver_id', $user->id)->where('is_read', false)->count(),
            'documents'         => $user->documents()->count(),
        ];

        $recentActivities = \App\Models\ProjectActivity::whereIn(
            'project_id', $user->projects()->pluck('id')
        )->with('project')->latest()->take(10)->get();

        $unreadNotifications = $user->customNotifications()->where('is_read', false)->count();

        return view('client.dashboard', compact('user', 'projects', 'stats', 'recentActivities', 'unreadNotifications'));
    }

    public function notifications()
    {
        $notifications = auth()->user()->customNotifications()->latest()->paginate(20);
        auth()->user()->customNotifications()->where('is_read', false)->update(['is_read' => true]);
        return view('client.notifications', compact('notifications'));
    }

    public function markNotificationRead(int $id)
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
