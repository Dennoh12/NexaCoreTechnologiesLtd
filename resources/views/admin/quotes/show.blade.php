@extends('layouts.admin')
@section('title', 'Quote — ' . $quote->name)
@section('page-title', 'Quote Request')

@section('content')

<div class="mb-6 flex items-center justify-between">
    <a href="{{ route('admin.quotes.index') }}" class="text-sm text-muted hover:text-primary flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Quotes
    </a>
    <div class="flex items-center gap-2">
        <form method="POST" action="{{ route('admin.quotes.status', $quote) }}">
            @csrf @method('PUT')
            <select name="status" onchange="this.form.submit()" class="input text-sm py-1.5">
                @foreach(['new','reviewed','converted','rejected'] as $s)
                <option value="{{ $s }}" {{ $quote->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </form>
        <form method="POST" action="{{ route('admin.quotes.destroy', $quote) }}" class="inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn-danger btn-sm" data-confirm="Delete this quote request?">Delete</button>
        </form>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    {{-- Quote Details --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="card">
            <div class="flex items-start justify-between mb-5">
                <div>
                    <h2 class="text-xl font-bold text-dark">{{ $quote->name }}</h2>
                    <p class="text-sm text-muted">{{ $quote->email }} {{ $quote->phone ? '• '.$quote->phone : '' }}</p>
                    @if($quote->company_name)
                    <p class="text-sm text-muted">{{ $quote->company_name }}</p>
                    @endif
                </div>
                {!! $quote->status_badge !!}
            </div>

            <div class="space-y-4">
                <div>
                    <p class="text-xs text-muted uppercase tracking-wide mb-2">Requested Services</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($quote->services as $service)
                        <span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full">{{ $service }}</span>
                        @endforeach
                    </div>
                </div>

                @if($quote->budget)
                <div>
                    <p class="text-xs text-muted uppercase tracking-wide mb-1">Budget Range</p>
                    <p class="text-sm font-medium text-dark">{{ $quote->budget }}</p>
                </div>
                @endif

                @if($quote->timeline)
                <div>
                    <p class="text-xs text-muted uppercase tracking-wide mb-1">Timeline</p>
                    <p class="text-sm font-medium text-dark">{{ $quote->timeline }}</p>
                </div>
                @endif

                @if($quote->message)
                <div>
                    <p class="text-xs text-muted uppercase tracking-wide mb-2">Project Details</p>
                    <p class="text-sm text-nexatext bg-slate-50 rounded-lg p-4">{{ $quote->message }}</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Admin Notes --}}
        <div class="card">
            <h3 class="font-semibold text-dark mb-4">Reply to Client</h3>
            <form method="POST" action="{{ route('admin.quotes.reply', $quote) }}">
                @csrf
                <textarea name="message" rows="4" class="input resize-none mb-3" placeholder="Type a reply message..." required></textarea>
                <button type="submit" class="btn-primary btn-sm">Send Reply Email</button>
            </form>
        </div>
    </div>

    {{-- Actions --}}
    <div class="space-y-6">
        <div class="card">
            <h3 class="font-semibold text-dark mb-4">Quick Actions</h3>
            <div class="space-y-2">
                <a href="{{ route('admin.clients.create') }}?name={{ urlencode($quote->name) }}&email={{ urlencode($quote->email) }}&phone={{ urlencode($quote->phone) }}&company={{ urlencode($quote->company_name) }}"
                   class="flex items-center gap-2 p-3 rounded-lg hover:bg-slate-50 text-sm text-nexatext transition-colors">
                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    Convert to Client
                </a>
                <a href="mailto:{{ $quote->email }}"
                   class="flex items-center gap-2 p-3 rounded-lg hover:bg-slate-50 text-sm text-nexatext transition-colors">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Reply via Email
                </a>
            </div>
        </div>

        <div class="card">
            <h3 class="font-semibold text-dark mb-3">Request Info</h3>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <dt class="text-muted">Submitted</dt>
                    <dd class="text-dark">{{ $quote->created_at->format('d M Y') }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-muted">Time ago</dt>
                    <dd class="text-dark">{{ $quote->created_at->diffForHumans() }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-muted">Source</dt>
                    <dd class="text-dark">Website Form</dd>
                </div>
            </dl>
        </div>
    </div>
</div>

@endsection
