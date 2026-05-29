@extends('layouts.client')
@section('title', $project->title)
@section('page-title', $project->title)

@section('content')

<div class="mb-4">
    <a href="{{ route('client.projects.index') }}" class="inline-flex items-center gap-1 text-sm text-muted hover:text-primary transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Projects
    </a>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        {{-- Info --}}
        <div class="card">
            <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-xl font-bold text-dark">{{ $project->title }}</h2>
                    <p class="text-muted text-sm">{{ $project->service_type }}</p>
                </div>
                {!! $project->status_badge !!}
            </div>
            @if($project->description)
            <p class="text-muted text-sm leading-relaxed mb-4">{{ $project->description }}</p>
            @endif
            <div class="grid sm:grid-cols-3 gap-4 pt-4 border-t border-slate-50">
                <div>
                    <p class="text-xs text-muted">Start Date</p>
                    <p class="font-medium text-nexatext text-sm">{{ $project->start_date ? $project->start_date->format('d/m/Y') : '—' }}</p>
                </div>
                <div>
                    <p class="text-xs text-muted">Deadline</p>
                    <p class="font-medium text-sm {{ $project->deadline && $project->deadline->isPast() && $project->status !== 'completed' ? 'text-red-600' : 'text-nexatext' }}">
                        {{ $project->deadline ? $project->deadline->format('d/m/Y') : '—' }}
                    </p>
                </div>
                <div>
                    <p class="text-xs text-muted">Overall Progress</p>
                    <div class="flex items-center gap-2 mt-1">
                        <div class="flex-1 progress-bar">
                            <div class="progress-fill" style="width: {{ $project->progress }}%"></div>
                        </div>
                        <span class="text-sm font-bold text-primary">{{ $project->progress }}%</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Milestones --}}
        @if($project->milestones->count() > 0)
        <div class="card">
            <h3 class="font-semibold text-dark mb-4">Project Milestones</h3>
            <div class="flex items-center gap-0">
                @foreach($project->milestones as $i => $milestone)
                <div class="flex-1 flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center border-2 z-10
                        {{ $milestone->status === 'completed' ? 'bg-green-500 border-green-500 text-white' :
                           ($milestone->status === 'in_progress' ? 'bg-primary border-primary text-white' :
                           'bg-white border-slate-200 text-muted') }}">
                        @if($milestone->status === 'completed')
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        @else
                        <span class="text-xs font-bold">{{ $i + 1 }}</span>
                        @endif
                    </div>
                    <p class="text-xs mt-2 text-center font-medium
                        {{ $milestone->status === 'completed' ? 'text-green-600' :
                           ($milestone->status === 'in_progress' ? 'text-primary' : 'text-muted') }}">
                        {{ $milestone->title }}
                    </p>
                </div>
                @if(!$loop->last)
                <div class="flex-1 h-0.5 {{ $milestone->status === 'completed' ? 'bg-green-500' : 'bg-slate-200' }} mb-5 -mx-1"></div>
                @endif
                @endforeach
            </div>
        </div>
        @endif

        {{-- Activity --}}
        <div class="card">
            <h3 class="font-semibold text-dark mb-4">Activity Log</h3>
            @if($project->activities->count() > 0)
            <div class="space-y-3">
                @foreach($project->activities as $activity)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 bg-primary/10 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-xs font-semibold text-primary">{{ substr($activity->creator->name, 0, 1) }}</span>
                    </div>
                    <div>
                        <p class="text-sm text-nexatext">{{ $activity->description }}</p>
                        <p class="text-xs text-muted">{{ $activity->creator->name }} • {{ $activity->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-muted text-center py-4">No activity logged yet.</p>
            @endif
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="space-y-6">
        {{-- Files --}}
        <div class="card">
            <h3 class="font-semibold text-dark mb-4">Project Files</h3>
            @if($project->documents->count() > 0)
            <div class="space-y-2">
                @foreach($project->documents as $doc)
                <div class="flex items-center gap-2 p-2 rounded-lg hover:bg-slate-50">
                    <div class="w-8 h-8 bg-slate-100 rounded flex items-center justify-center flex-shrink-0 text-xs font-bold text-muted uppercase">{{ $doc->file_type }}</div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-medium text-nexatext truncate">{{ $doc->name }}</p>
                        <p class="text-xs text-muted">{{ $doc->file_size_formatted }}</p>
                    </div>
                    <a href="{{ route('client.documents.download', $doc) }}" class="text-primary hover:text-accent">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    </a>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-muted">No files attached.</p>
            @endif
        </div>

        {{-- Invoices --}}
        @if($project->invoices->count() > 0)
        <div class="card">
            <h3 class="font-semibold text-dark mb-4">Related Invoices</h3>
            <div class="space-y-2">
                @foreach($project->invoices as $invoice)
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-nexatext">{{ $invoice->invoice_number }}</p>
                        <p class="text-xs text-muted">KES {{ number_format($invoice->total_amount, 2) }}</p>
                    </div>
                    <a href="{{ route('client.invoices.show', $invoice) }}" class="text-xs text-primary hover:underline">View</a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Help --}}
        <div class="card bg-primary border-0 text-white">
            <h3 class="font-semibold mb-2">Need Help?</h3>
            <p class="text-white/80 text-sm mb-3">Contact our team for project-related questions.</p>
            <a href="{{ route('client.messages.index') }}" class="block text-center py-2 bg-white text-primary font-semibold rounded-lg text-sm hover:bg-slate-100 transition-colors">Send Message</a>
        </div>
    </div>
</div>

@endsection
