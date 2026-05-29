@extends('layouts.client')
@section('title', 'My Projects')
@section('page-title', 'My Projects')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-muted">All your projects at a glance.</p>
    <a href="{{ route('quote') }}" class="btn-primary btn-sm">+ Request New Service</a>
</div>

@if($projects->count() > 0)
<div class="grid gap-4">
    @foreach($projects as $project)
    <div class="card hover:border-primary transition-all">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="flex-1">
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <h3 class="font-semibold text-dark">{{ $project->title }}</h3>
                    {!! $project->status_badge !!}
                </div>
                <p class="text-sm text-muted mb-3">{{ $project->service_type }}</p>
                <div class="grid sm:grid-cols-3 gap-4 text-sm">
                    <div>
                        <p class="text-xs text-muted">Start Date</p>
                        <p class="font-medium text-nexatext">{{ $project->start_date ? $project->start_date->format('d/m/Y') : '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-muted">Deadline</p>
                        <p class="font-medium text-nexatext {{ $project->deadline && $project->deadline->isPast() && $project->status !== 'completed' ? 'text-red-600' : '' }}">
                            {{ $project->deadline ? $project->deadline->format('d/m/Y') : '—' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-muted">Progress</p>
                        <div class="flex items-center gap-2">
                            <div class="flex-1 progress-bar">
                                <div class="progress-fill" style="width: {{ $project->progress }}%"></div>
                            </div>
                            <span class="text-xs font-medium text-primary">{{ $project->progress }}%</span>
                        </div>
                    </div>
                </div>
            </div>
            <a href="{{ route('client.projects.show', $project) }}" class="btn-secondary btn-sm self-start sm:self-center whitespace-nowrap">
                View Details
            </a>
        </div>
    </div>
    @endforeach
</div>
<div class="mt-6">{{ $projects->links() }}</div>
@else
<div class="card text-center py-16">
    <svg class="w-16 h-16 text-muted/30 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
    <h3 class="text-lg font-semibold text-dark mb-2">No Projects Yet</h3>
    <p class="text-muted text-sm mb-6">You don't have any projects. Submit a service request to get started.</p>
    <a href="{{ route('quote') }}" class="btn-primary">Request a Service</a>
</div>
@endif

@endsection
