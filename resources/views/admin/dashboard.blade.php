@extends('layouts.admin')
@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
    <div class="stat-card xl:col-span-1">
        <div class="stat-icon bg-blue-100">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-dark">{{ $stats['total_clients'] }}</p>
            <p class="text-xs text-muted">Total Clients</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-purple-100">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-dark">{{ $stats['active_projects'] }}</p>
            <p class="text-xs text-muted">Active Projects</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-yellow-100">
            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-2m-4-1v8m0 0l3-3m-3 3L9 8m-5 5h2.586a1 1 0 01.707.293l2.414 2.414a1 1 0 00.707.293h3.172a1 1 0 00.707-.293l2.414-2.414a1 1 0 01.707-.293H20"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-dark">{{ $stats['pending_quotes'] }}</p>
            <p class="text-xs text-muted">Pending Quotes</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-green-100">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-dark">KES {{ number_format($stats['total_revenue'], 0) }}</p>
            <p class="text-xs text-muted">Total Revenue</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-red-100">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-dark">{{ $stats['unpaid_invoices'] }}</p>
            <p class="text-xs text-muted">Unpaid Invoices</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-indigo-100">
            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-dark">{{ $stats['new_messages'] }}</p>
            <p class="text-xs text-muted">New Messages</p>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6 mb-6">
    {{-- Revenue Chart --}}
    <div class="lg:col-span-2 card min-w-0">
        <h3 class="font-semibold text-dark mb-4">Monthly Revenue — {{ date('Y') }}</h3>
        <div class="relative h-64 sm:h-72"><canvas id="revenueChart"></canvas></div>
    </div>

    {{-- Project Status --}}
    <div class="card min-w-0">
        <h3 class="font-semibold text-dark mb-4">Project Status</h3>
        <div class="relative h-56"><canvas id="statusChart"></canvas></div>
        <div class="mt-3 space-y-1">
            @foreach($projectStatuses as $status => $count)
            <div class="flex justify-between text-sm">
                <span class="text-muted capitalize">{{ str_replace('_', ' ', $status) }}</span>
                <span class="font-medium text-dark">{{ $count }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    {{-- Recent Quotes --}}
    <div class="card min-w-0">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-dark">Latest Quotes</h3>
            <a href="{{ route('admin.quotes.index') }}" class="text-sm text-primary hover:underline">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="table-th">Name</th>
                        <th class="table-th">Services</th>
                        <th class="table-th">Status</th>
                        <th class="table-th">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($recentQuotes as $quote)
                    <tr>
                        <td class="table-td font-medium">
                            <a href="{{ route('admin.quotes.show', $quote) }}" class="hover:text-primary">{{ $quote->name }}</a>
                        </td>
                        <td class="table-td text-xs text-muted">{{ implode(', ', array_slice($quote->services, 0, 2)) }}{{ count($quote->services) > 2 ? '...' : '' }}</td>
                        <td class="table-td">{!! $quote->status_badge !!}</td>
                        <td class="table-td text-xs">{{ $quote->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Activity --}}
    <div class="card min-w-0">
        <h3 class="font-semibold text-dark mb-4">Recent Activity</h3>
        @if($recentActivity->count() > 0)
        <div class="space-y-3">
            @foreach($recentActivity as $activity)
            <div class="flex items-start gap-2">
                <div class="w-2 h-2 bg-primary rounded-full mt-2 flex-shrink-0"></div>
                <div>
                    <p class="text-sm text-nexatext">{{ $activity->description }}</p>
                    <p class="text-xs text-muted">{{ $activity->project->title }} • {{ $activity->created_at->diffForHumans() }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-sm text-muted text-center py-6">No activity yet.</p>
        @endif
    </div>
</div>

@push('scripts')
<script>
const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
const revenueData = @json($revenueData);

document.addEventListener('DOMContentLoaded', () => {
new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: months,
        datasets: [{
            label: 'Revenue (KES)',
            data: revenueData,
            backgroundColor: '#1D4ED8',
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: '#f1f5f9' },
                ticks: { callback: v => 'KES ' + v.toLocaleString() }
            },
            x: { grid: { display: false } }
        }
    }
});

const statuses = @json($projectStatuses);
const statusLabels = Object.keys(statuses).map(s => s.replace('_', ' ').replace(/\b\w/g, c => c.toUpperCase()));
const statusValues = Object.values(statuses);
const statusColors = ['#EAB308','#1D4ED8','#A855F7','#22C55E','#EF4444'];

new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: statusLabels,
        datasets: [{
            data: statusValues,
            backgroundColor: statusColors.slice(0, statusLabels.length),
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } },
        cutout: '65%',
    }
});
});
</script>
@endpush

@endsection
