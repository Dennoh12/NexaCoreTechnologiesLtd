@extends('layouts.client')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Welcome --}}
<div class="mb-6">
    <h2 class="text-2xl font-bold text-dark">Welcome back, {{ auth()->user()->name }}! 👋</h2>
    <p class="text-muted mt-1">Here's an overview of your projects and account.</p>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="stat-card">
        <div class="stat-icon bg-blue-100">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-dark">{{ $stats['active_projects'] }}</p>
            <p class="text-sm text-muted">Active Projects</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-yellow-100">
            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-dark">{{ $stats['pending_invoices'] }}</p>
            <p class="text-sm text-muted">Pending Invoices</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-green-100">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-dark">{{ $stats['unread_messages'] }}</p>
            <p class="text-sm text-muted">Unread Messages</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-purple-100">
            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-dark">{{ $stats['documents'] }}</p>
            <p class="text-sm text-muted">Documents</p>
        </div>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    {{-- Recent Projects --}}
    <div class="lg:col-span-2">
        <div class="card">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-semibold text-dark">Recent Projects</h3>
                <a href="{{ route('client.projects.index') }}" class="text-sm text-primary hover:underline">View All</a>
            </div>
            @if($projects->count() > 0)
            <div class="space-y-4">
                @foreach($projects as $project)
                <div class="flex items-start gap-3 pb-4 border-b border-slate-50 last:border-0">
                    <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2">
                            <p class="font-medium text-dark truncate">{{ $project->title }}</p>
                            {!! $project->status_badge !!}
                        </div>
                        <p class="text-xs text-muted mt-0.5">{{ $project->service_type }}</p>
                        <div class="mt-2">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs text-muted">Progress</span>
                                <span class="text-xs font-medium text-primary">{{ $project->progress }}%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $project->progress }}%"></div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('client.projects.show', $project) }}" class="text-primary flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8">
                <svg class="w-12 h-12 text-muted/30 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <p class="text-muted text-sm">No projects yet</p>
                <a href="{{ route('quote') }}" class="btn-primary btn-sm mt-3">Request a Service</a>
            </div>
            @endif
        </div>
    </div>

    {{-- Quick Actions + Activity --}}
    <div class="space-y-6">
        {{-- Quick Actions --}}
        <div class="card">
            <h3 class="font-semibold text-dark mb-4">Quick Actions</h3>
            <div class="space-y-2">
                <a href="{{ route('quote') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 transition-colors">
                    <div class="w-9 h-9 bg-primary/10 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <span class="text-sm font-medium text-nexatext">Request New Service</span>
                </a>
                <a href="{{ route('client.messages.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 transition-colors">
                    <div class="w-9 h-9 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    </div>
                    <span class="text-sm font-medium text-nexatext">Send Message</span>
                </a>
                <a href="{{ route('client.documents.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 transition-colors">
                    <div class="w-9 h-9 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    </div>
                    <span class="text-sm font-medium text-nexatext">Upload Document</span>
                </a>
                <a href="{{ route('client.invoices.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 transition-colors">
                    <div class="w-9 h-9 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <span class="text-sm font-medium text-nexatext">View Invoices</span>
                </a>
            </div>
        </div>

        {{-- Recent Activity --}}
        <div class="card">
            <h3 class="font-semibold text-dark mb-4">Recent Activity</h3>
            @if($recentActivities->count() > 0)
            <div class="space-y-3">
                @foreach($recentActivities->take(5) as $activity)
                <div class="flex items-start gap-2">
                    <div class="w-2 h-2 bg-primary rounded-full mt-2 flex-shrink-0"></div>
                    <div>
                        <p class="text-xs text-nexatext">{{ $activity->description }}</p>
                        <p class="text-xs text-muted">{{ $activity->project->title }} • {{ $activity->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-muted text-center py-4">No recent activity</p>
            @endif
        </div>
    </div>
</div>

@endsection
