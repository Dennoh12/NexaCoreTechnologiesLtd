<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Message;
use App\Models\Project;
use App\Models\Quote;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_clients'    => User::where('role', 'client')->count(),
            'active_projects'  => Project::whereIn('status', ['pending', 'in_progress', 'review'])->count(),
            'pending_quotes'   => Quote::where('status', 'new')->count(),
            'total_revenue'    => Invoice::where('status', 'paid')->sum('total'),
            'unpaid_invoices'  => Invoice::where('status', 'unpaid')->count(),
            'new_messages'     => Message::where('is_read', false)
                ->where('receiver_id', auth()->id())->count(),
        ];

        $recentQuotes = Quote::latest()->take(5)->get();

        $monthlyRevenue = Invoice::where('status', 'paid')
            ->selectRaw("CAST(strftime('%m', paid_at) AS INTEGER) as month, SUM(total) as total")
            ->whereRaw("strftime('%Y', paid_at) = ?", [now()->year])
            ->groupByRaw("strftime('%m', paid_at)")
            ->orderByRaw("strftime('%m', paid_at)")
            ->get()
            ->keyBy('month');

        $revenueData = [];
        for ($m = 1; $m <= 12; $m++) {
            $revenueData[] = (float) ($monthlyRevenue->get($m)?->total ?? 0);
        }

        $projectStatuses = Project::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $recentActivity = \App\Models\ProjectActivity::with(['project', 'creator'])->latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'stats', 'recentQuotes', 'revenueData', 'projectStatuses', 'recentActivity'
        ));
    }
}
