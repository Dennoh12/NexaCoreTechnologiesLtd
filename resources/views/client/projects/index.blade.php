@extends('layouts.client')
@section('title', 'My Projects')
@section('page-title', 'My Projects')

@section('content')

<div class="page-header">
    <div>
        <h2>My projects</h2>
        <p>Track the progress, deadlines and status of all your projects.</p>
    </div>
    <a href="{{ route('quote') }}" class="btn-primary self-start sm:self-auto">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        Request new service
    </a>
</div>

@if($projects->count() > 0)
<div class="grid md:grid-cols-2 gap-4 sm:gap-5">
    @foreach($projects as $project)
    @php $overdue = $project->deadline && $project->deadline->isPast() && $project->status !== 'completed'; @endphp
    <a href="{{ route('client.projects.show', $project) }}" class="group card hover-lift hover:border-primary/30 flex flex-col min-w-0">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <span class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center flex-shrink-0 font-semibold">
                    {{ strtoupper(substr($project->title, 0, 1)) }}
                </span>
                <div class="min-w-0">
                    <h3 class="font-semibold text-dark truncate group-hover:text-primary transition-colors">{{ $project->title }}</h3>
                    <p class="text-xs text-muted truncate">{{ $project->service_type }}</p>
                </div>
            </div>
            {!! $project->status_badge !!}
        </div>

        <div class="mt-5">
            <div class="flex items-center justify-between text-xs mb-1.5">
                <span class="text-muted">Progress</span>
                <span class="font-semibold text-dark">{{ $project->progress }}%</span>
            </div>
            <div class="progress-bar"><div class="progress-fill" style="width: {{ $project->progress }}%"></div></div>
        </div>

        <dl class="mt-5 pt-4 border-t border-slate-100 grid grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-xs text-muted">Start date</dt>
                <dd class="mt-0.5 font-medium text-dark">{{ $project->start_date?->format('M j, Y') ?? 'N/A' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-muted">Deadline</dt>
                <dd class="mt-0.5 font-medium {{ $overdue ? 'text-red-600' : 'text-dark' }}">
                    {{ $project->deadline?->format('M j, Y') ?? 'N/A' }}
                    @if($overdue)<span class="text-xs font-normal">(overdue)</span>@endif
                </dd>
            </div>
        </dl>
    </a>
    @endforeach
</div>
<div class="mt-8">{{ $projects->links() }}</div>
@else
<div class="card empty-state py-16">
    <div class="empty-state-icon">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z"/></svg>
    </div>
    <h3 class="text-lg font-semibold text-dark">No projects yet</h3>
    <p class="mt-1 text-sm text-muted max-w-sm">Submit a service request and our team will set up your project here.</p>
    <a href="{{ route('quote') }}" class="btn-primary mt-6">Request a service</a>
</div>
@endif

@endsection
