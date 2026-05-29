@extends('layouts.admin')
@section('title', $project->title)
@section('page-title', 'Project Details')

@section('content')

<div class="mb-6 flex items-center justify-between">
    <a href="{{ route('admin.projects.index') }}" class="text-sm text-muted hover:text-primary flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Projects
    </a>
    <a href="{{ route('admin.projects.edit', $project) }}" class="btn-primary btn-sm">Edit Project</a>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    {{-- Main Info --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="card">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h2 class="text-xl font-bold text-dark">{{ $project->title }}</h2>
                    <p class="text-sm text-muted mt-1">{{ $project->service_type }}</p>
                </div>
                {!! $project->status_badge !!}
            </div>
            @if($project->description)
            <p class="text-sm text-nexatext">{{ $project->description }}</p>
            @endif
            <div class="mt-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-muted">Overall Progress</span>
                    <span class="text-sm font-bold text-primary">{{ $project->progress }}%</span>
                </div>
                <div class="progress-bar h-3"><div class="progress-fill" style="width:{{ $project->progress }}%"></div></div>
            </div>
        </div>

        {{-- Milestones --}}
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-dark">Milestones</h3>
                <button x-data x-on:click="$dispatch('open-milestone-modal')" class="btn-primary btn-sm">Add Milestone</button>
            </div>
            @if($project->milestones->count() > 0)
            <div class="space-y-3">
                @foreach($project->milestones->sortBy('order') as $milestone)
                <div class="flex items-center gap-3 p-3 rounded-lg border {{ $milestone->is_completed ? 'border-green-200 bg-green-50' : 'border-slate-100' }}">
                    <form method="POST" action="{{ route('admin.projects.milestone.update', [$project, $milestone]) }}">
                        @csrf @method('PUT')
                        <button type="submit" class="w-5 h-5 rounded-full border-2 flex-shrink-0 {{ $milestone->is_completed ? 'bg-green-500 border-green-500' : 'border-slate-300' }} flex items-center justify-center">
                            @if($milestone->is_completed)
                            <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            @endif
                        </button>
                    </form>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-dark {{ $milestone->is_completed ? 'line-through text-muted' : '' }}">{{ $milestone->title }}</p>
                        @if($milestone->due_date)
                        <p class="text-xs text-muted">Due: {{ $milestone->due_date->format('d M Y') }}</p>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('admin.projects.milestone.delete', [$project, $milestone]) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-muted hover:text-red-500" data-confirm="Delete this milestone?">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </form>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-muted text-center py-4">No milestones yet.</p>
            @endif
        </div>

        {{-- Activity Log --}}
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-dark">Activity Log</h3>
            </div>
            <form method="POST" action="{{ route('admin.projects.activity', $project) }}" class="mb-4">
                @csrf
                <div class="flex gap-2">
                    <input type="text" name="description" placeholder="Add activity note..." class="input flex-1" required>
                    <button type="submit" class="btn-primary btn-sm">Add</button>
                </div>
            </form>
            @if($project->activities->count() > 0)
            <div class="space-y-3">
                @foreach($project->activities->sortByDesc('created_at') as $activity)
                <div class="flex items-start gap-2">
                    <div class="w-2 h-2 bg-primary rounded-full mt-2 flex-shrink-0"></div>
                    <div>
                        <p class="text-sm text-nexatext">{{ $activity->description }}</p>
                        <p class="text-xs text-muted">{{ $activity->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-muted">No activity yet.</p>
            @endif
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="space-y-6">
        <div class="card">
            <h3 class="font-semibold text-dark mb-4">Project Info</h3>
            <dl class="space-y-3">
                <div class="flex justify-between text-sm">
                    <dt class="text-muted">Client</dt>
                    <dd><a href="{{ route('admin.clients.show', $project->client) }}" class="text-primary font-medium hover:underline">{{ $project->client->name }}</a></dd>
                </div>
                <div class="flex justify-between text-sm">
                    <dt class="text-muted">Start Date</dt>
                    <dd class="text-dark">{{ $project->start_date ? $project->start_date->format('d M Y') : '—' }}</dd>
                </div>
                <div class="flex justify-between text-sm">
                    <dt class="text-muted">Deadline</dt>
                    <dd class="text-dark">{{ $project->deadline ? $project->deadline->format('d M Y') : '—' }}</dd>
                </div>
                <div class="flex justify-between text-sm">
                    <dt class="text-muted">Budget</dt>
                    <dd class="text-dark font-medium">{{ $project->budget ? 'KES '.number_format($project->budget,0) : '—' }}</dd>
                </div>
                <div class="flex justify-between text-sm">
                    <dt class="text-muted">Created</dt>
                    <dd class="text-dark">{{ $project->created_at->format('d M Y') }}</dd>
                </div>
            </dl>
        </div>

        {{-- Quick Status Update --}}
        <div class="card">
            <h3 class="font-semibold text-dark mb-4">Update Status</h3>
            <form method="POST" action="{{ route('admin.projects.update', $project) }}" class="space-y-3">
                @csrf @method('PUT')
                <input type="hidden" name="_quick" value="1">
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input">
                        @foreach(['pending','in_progress','review','completed','on_hold','cancelled'] as $s)
                        <option value="{{ $s }}" {{ $project->status === $s ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Progress (%)</label>
                    <input type="number" name="progress" value="{{ $project->progress }}" min="0" max="100" class="input">
                </div>
                <button type="submit" class="btn-primary w-full justify-center">Update</button>
            </form>
        </div>

        {{-- Documents --}}
        @if($project->documents->count() > 0)
        <div class="card">
            <h3 class="font-semibold text-dark mb-4">Documents ({{ $project->documents->count() }})</h3>
            <div class="space-y-2">
                @foreach($project->documents as $doc)
                <a href="{{ Storage::url($doc->file_path) }}" target="_blank" class="flex items-center gap-2 text-sm text-primary hover:underline">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    {{ $doc->title }}
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Add Milestone Modal --}}
<div x-data="{ open: false }" x-on:open-milestone-modal.window="open = true">
    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6">
            <h3 class="font-semibold text-dark mb-4">Add Milestone</h3>
            <form method="POST" action="{{ route('admin.projects.milestone', $project) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="label">Title</label>
                    <input type="text" name="title" required class="input">
                </div>
                <div>
                    <label class="label">Due Date (optional)</label>
                    <input type="date" name="due_date" class="input">
                </div>
                <div class="flex gap-2 pt-1">
                    <button type="submit" class="btn-primary flex-1 justify-center">Add</button>
                    <button type="button" x-on:click="open = false" class="btn-secondary flex-1 justify-center">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
