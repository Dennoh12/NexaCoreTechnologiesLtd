@extends('layouts.client')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
@php
    $firstName = \Illuminate\Support\Str::before(auth()->user()->name, ' ');
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $statCards = [
        ['Active projects', $stats['active_projects'], route('client.projects.index'), 'bg-blue-50 text-blue-600', 'M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z'],
        ['Pending invoices', $stats['pending_invoices'], route('client.invoices.index'), 'bg-amber-50 text-amber-600', 'M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185zM9.75 9h.008v.008H9.75V9zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 4.5h.008v.008h-.008V13.5zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z'],
        ['Unread messages', $stats['unread_messages'], route('client.messages.index'), 'bg-emerald-50 text-emerald-600', 'M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155'],
        ['Documents', $stats['documents'], route('client.documents.index'), 'bg-violet-50 text-violet-600', 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
    ];
    $actions = [
        ['Request a new service', 'Get a quote in 24 hours', route('quote'), 'bg-primary/10 text-primary', 'M12 4.5v15m7.5-7.5h-15'],
        ['Message the team', 'Chat with your project team', route('client.messages.index'), 'bg-emerald-50 text-emerald-600', 'M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z'],
        ['Upload a document', 'Share files securely', route('client.documents.index'), 'bg-violet-50 text-violet-600', 'M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5'],
        ['Pay an invoice', 'Pay instantly with M-Pesa', route('client.invoices.index'), 'bg-amber-50 text-amber-600', 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z'],
    ];
@endphp

{{-- Welcome banner --}}
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-dark via-slate-900 to-primary/90 text-white p-6 sm:p-8 mb-6">
    <div class="absolute inset-0 bg-grid opacity-40 [mask-image:radial-gradient(ellipse_at_top_right,black_10%,transparent_60%)]"></div>
    <div class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-sky-400/20 blur-3xl pointer-events-none"></div>
    <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
        <div class="min-w-0">
            <p class="text-sm text-sky-300 font-medium">{{ $greeting }},</p>
            <h2 class="mt-1 text-2xl sm:text-3xl font-bold tracking-tight truncate">{{ $firstName }} 👋</h2>
            <p class="mt-2 text-sm text-slate-300 max-w-lg">Here's what's happening with your projects today.</p>
        </div>
        <a href="{{ route('quote') }}" class="btn bg-white text-dark hover:bg-slate-100 self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            New request
        </a>
    </div>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4 mb-6">
    @foreach($statCards as [$label, $value, $href, $tone, $icon])
    <a href="{{ $href }}" class="stat-card hover:border-primary/30 hover:shadow-md transition flex-col items-start sm:flex-row sm:items-center gap-3 sm:gap-4">
        <span class="stat-icon {{ $tone }}">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
        </span>
        <span class="min-w-0 block">
            <span class="stat-value block">{{ $value }}</span>
            <span class="stat-label block">{{ $label }}</span>
        </span>
    </a>
    @endforeach
</div>

<div class="grid lg:grid-cols-3 gap-6">
    {{-- Recent projects --}}
    <div class="lg:col-span-2 min-w-0">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent projects</h3>
                <a href="{{ route('client.projects.index') }}" class="card-link">View all →</a>
            </div>
            @if($projects->count() > 0)
            <ul class="-mx-5 sm:-mx-6 divide-y divide-slate-100">
                @foreach($projects as $project)
                <li>
                    <a href="{{ route('client.projects.show', $project) }}" class="group flex items-center gap-4 px-5 sm:px-6 py-4 hover:bg-slate-50/70 transition-colors">
                        <span class="hidden sm:flex w-11 h-11 rounded-xl bg-primary/10 text-primary items-center justify-center flex-shrink-0 font-semibold">
                            {{ strtoupper(substr($project->title, 0, 1)) }}
                        </span>
                        <span class="flex-1 min-w-0">
                            <span class="flex items-start justify-between gap-3">
                                <span class="min-w-0">
                                    <span class="block font-medium text-dark truncate group-hover:text-primary transition-colors">{{ $project->title }}</span>
                                    <span class="block text-xs text-muted mt-0.5 truncate">{{ $project->service_type }}</span>
                                </span>
                                {!! $project->status_badge !!}
                            </span>
                            <span class="mt-3 flex items-center gap-3">
                                <span class="progress-bar flex-1"><span class="progress-fill block" style="width: {{ $project->progress }}%"></span></span>
                                <span class="text-xs font-semibold text-dark w-9 text-right">{{ $project->progress }}%</span>
                            </span>
                        </span>
                        <svg class="hidden sm:block w-5 h-5 text-slate-300 group-hover:text-primary flex-shrink-0 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </a>
                </li>
                @endforeach
            </ul>
            @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z"/></svg>
                </div>
                <p class="font-medium text-dark">No projects yet</p>
                <p class="mt-1 text-sm text-muted">Request a service and your project will appear here.</p>
                <a href="{{ route('quote') }}" class="btn-primary btn-sm mt-4">Request a service</a>
            </div>
            @endif
        </div>
    </div>

    <div class="space-y-6 min-w-0">
        {{-- Quick actions --}}
        <div class="card">
            <h3 class="card-title mb-3">Quick actions</h3>
            <div class="grid sm:grid-cols-2 lg:grid-cols-1 gap-1 -mx-2">
                @foreach($actions as [$label, $hint, $href, $tone, $icon])
                <a href="{{ $href }}" class="group flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                    <span class="w-10 h-10 rounded-xl {{ $tone }} flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-sm font-medium text-dark group-hover:text-primary transition-colors">{{ $label }}</span>
                        <span class="block text-xs text-muted truncate">{{ $hint }}</span>
                    </span>
                </a>
                @endforeach
            </div>
        </div>

        {{-- Recent activity --}}
        <div class="card">
            <h3 class="card-title mb-4">Recent activity</h3>
            @if($recentActivities->count() > 0)
            <ol class="relative space-y-5 before:absolute before:left-[5px] before:top-2 before:bottom-2 before:w-px before:bg-slate-200">
                @foreach($recentActivities->take(5) as $activity)
                <li class="relative pl-6">
                    <span class="absolute left-0 top-1.5 w-[11px] h-[11px] rounded-full bg-white ring-2 ring-primary"></span>
                    <p class="text-sm text-nexatext leading-snug break-words">{{ $activity->description }}</p>
                    <p class="mt-0.5 text-xs text-muted truncate">{{ $activity->project->title }} · {{ $activity->created_at->diffForHumans() }}</p>
                </li>
                @endforeach
            </ol>
            @else
            <p class="text-sm text-muted text-center py-6">No recent activity yet.</p>
            @endif
        </div>
    </div>
</div>

@endsection
