@extends('layouts.client')
@section('title', $project->title)
@section('page-title', 'Project details')

@section('content')
@php
    $overdue = $project->deadline && $project->deadline->isPast() && $project->status !== 'completed';
    $milestones = $project->milestones;
    $doneCount = $milestones->where('is_completed', true)->count();
    $currentId = $milestones->firstWhere('is_completed', false)?->id;
@endphp

<a href="{{ route('client.projects.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-muted hover:text-primary transition-colors mb-4">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
    All projects
</a>

{{-- Overview --}}
<div class="card mb-6">
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
        <div class="flex items-start gap-4 min-w-0">
            <span class="hidden sm:flex w-14 h-14 rounded-2xl bg-gradient-to-br from-primary to-sky-500 text-white items-center justify-center text-xl font-bold flex-shrink-0">
                {{ strtoupper(substr($project->title, 0, 1)) }}
            </span>
            <div class="min-w-0">
                <h2 class="text-xl sm:text-2xl font-bold text-dark tracking-tight break-words">{{ $project->title }}</h2>
                <p class="mt-0.5 text-sm text-muted">{{ $project->service_type }}</p>
            </div>
        </div>
        <div class="flex-shrink-0">{!! $project->status_badge !!}</div>
    </div>

    @if($project->description)
    <p class="mt-5 text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $project->description }}</p>
    @endif

    <dl class="mt-6 pt-5 border-t border-slate-100 grid grid-cols-2 lg:grid-cols-4 gap-5">
        <div>
            <dt class="text-xs text-muted">Start date</dt>
            <dd class="mt-1 text-sm font-semibold text-dark">{{ $project->start_date?->format('M j, Y') ?? 'N/A' }}</dd>
        </div>
        <div>
            <dt class="text-xs text-muted">Deadline</dt>
            <dd class="mt-1 text-sm font-semibold {{ $overdue ? 'text-red-600' : 'text-dark' }}">{{ $project->deadline?->format('M j, Y') ?? 'N/A' }}</dd>
        </div>
        <div>
            <dt class="text-xs text-muted">Milestones</dt>
            <dd class="mt-1 text-sm font-semibold text-dark">{{ $doneCount }} / {{ $milestones->count() }} done</dd>
        </div>
        <div class="col-span-2 lg:col-span-1">
            <dt class="text-xs text-muted">Overall progress</dt>
            <dd class="mt-2 flex items-center gap-3">
                <span class="progress-bar flex-1"><span class="progress-fill block" style="width: {{ $project->progress }}%"></span></span>
                <span class="text-sm font-bold text-primary">{{ $project->progress }}%</span>
            </dd>
        </div>
    </dl>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6 min-w-0">
        {{-- Milestones --}}
        @if($milestones->count() > 0)
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Milestones</h3>
                <span class="text-xs font-medium text-muted">{{ $doneCount }} of {{ $milestones->count() }} complete</span>
            </div>
            <ol class="relative">
                @foreach($milestones as $milestone)
                @php $isCurrent = $milestone->id === $currentId; @endphp
                <li class="relative flex gap-4 pb-6 last:pb-0">
                    @unless($loop->last)
                    <span class="absolute left-[15px] top-8 bottom-0 w-0.5 {{ $milestone->is_completed ? 'bg-emerald-500' : 'bg-slate-200' }}"></span>
                    @endunless
                    <span class="relative z-10 w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 text-xs font-bold
                        {{ $milestone->is_completed ? 'bg-emerald-500 text-white' : ($isCurrent ? 'bg-primary text-white ring-4 ring-primary/15' : 'bg-white text-muted ring-2 ring-inset ring-slate-200') }}">
                        @if($milestone->is_completed)
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        @else
                        {{ $loop->iteration }}
                        @endif
                    </span>
                    <div class="flex-1 min-w-0 pt-1 flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1">
                        <p class="text-sm font-medium {{ $milestone->is_completed ? 'text-dark' : ($isCurrent ? 'text-primary' : 'text-muted') }}">
                            {{ $milestone->title }}
                            @if($isCurrent)<span class="ml-1.5 badge-blue">In progress</span>@endif
                        </p>
                        @if($milestone->due_date)
                        <span class="text-xs text-muted">Due {{ $milestone->due_date->format('M j, Y') }}</span>
                        @endif
                    </div>
                </li>
                @endforeach
            </ol>
        </div>
        @endif

        {{-- Activity --}}
        <div class="card">
            <h3 class="card-title mb-5">Activity</h3>
            @if($project->activities->count() > 0)
            <ul class="space-y-5">
                @foreach($project->activities as $activity)
                <li class="flex items-start gap-3">
                    <span class="w-9 h-9 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold flex items-center justify-center flex-shrink-0">
                        {{ strtoupper(substr($activity->creator->name ?? '?', 0, 1)) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm text-nexatext break-words">{{ $activity->description }}</p>
                        <p class="mt-0.5 text-xs text-muted">{{ $activity->creator->name ?? 'System' }} · <time datetime="{{ $activity->created_at->toIso8601String() }}" title="{{ $activity->created_at->format('M j, Y H:i') }}">{{ $activity->created_at->diffForHumans() }}</time></p>
                    </div>
                </li>
                @endforeach
            </ul>
            @else
            <p class="text-sm text-muted text-center py-6">No activity logged yet.</p>
            @endif
        </div>
    </div>

    <aside class="space-y-6 min-w-0">
        {{-- Files --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Files</h3>
                <a href="{{ route('client.documents.index') }}" class="card-link">Manage</a>
            </div>
            @if($project->documents->count() > 0)
            <ul class="-mx-2 space-y-1">
                @foreach($project->documents as $doc)
                <li class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-50">
                    <span class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center flex-shrink-0 text-[10px] font-bold text-slate-500 uppercase">{{ \Illuminate\Support\Str::limit($doc->file_type, 4, '') }}</span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-dark truncate">{{ $doc->name }}</p>
                        <p class="text-xs text-muted">{{ $doc->file_size_formatted }}</p>
                    </div>
                    <a href="{{ route('client.documents.download', $doc) }}" class="btn-icon" title="Download {{ $doc->name }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                    </a>
                </li>
                @endforeach
            </ul>
            @else
            <p class="text-sm text-muted">No files attached yet.</p>
            @endif
        </div>

        {{-- Invoices --}}
        @if($project->invoices->count() > 0)
        <div class="card">
            <h3 class="card-title mb-4">Invoices</h3>
            <ul class="-mx-2 space-y-1">
                @foreach($project->invoices as $invoice)
                <li>
                    <a href="{{ route('client.invoices.show', $invoice) }}" class="flex items-center justify-between gap-3 p-2 rounded-xl hover:bg-slate-50">
                        <span class="min-w-0">
                            <span class="block text-sm font-medium text-dark">{{ $invoice->invoice_number }}</span>
                            <span class="block text-xs text-muted">KES {{ number_format($invoice->total, 2) }}</span>
                        </span>
                        {!! $invoice->status_badge !!}
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- Help --}}
        <div class="rounded-2xl bg-gradient-to-br from-primary to-indigo-600 text-white p-6">
            <h3 class="font-semibold">Questions about this project?</h3>
            <p class="mt-1.5 text-sm text-blue-100">Our team usually replies within a few hours.</p>
            <a href="{{ route('client.messages.index') }}" class="btn w-full mt-5 bg-white text-primary hover:bg-blue-50">Message the team</a>
        </div>
    </aside>
</div>

@endsection
