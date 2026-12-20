@extends('layouts.admin')
@section('title', 'Message — ' . $message->name)
@section('page-title', 'Contact Message')

@section('content')

<div class="mb-6 flex items-center justify-between">
    <a href="{{ route('admin.contact-messages.index') }}" class="text-sm text-muted hover:text-primary flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Messages
    </a>
    <div class="flex items-center gap-2">
        <form method="POST" action="{{ route('admin.contact-messages.unread', $message) }}">
            @csrf @method('PUT')
            <button type="submit" class="btn-secondary btn-sm">Mark as Unread</button>
        </form>
        <form method="POST" action="{{ route('admin.contact-messages.destroy', $message) }}" class="inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn-danger btn-sm" data-confirm="Delete this message?">Delete</button>
        </form>
    </div>
</div>

<div class="card max-w-3xl">
    <div class="mb-5">
        <h2 class="text-xl font-bold text-dark">{{ $message->name }}</h2>
        <p class="text-sm text-muted">
            <a href="mailto:{{ $message->email }}" class="hover:text-primary">{{ $message->email }}</a>
            {{ $message->phone ? '• ' . $message->phone : '' }}
        </p>
        <p class="text-xs text-muted mt-1">{{ $message->created_at->format('d M Y, H:i') }}</p>
    </div>

    @if($message->service)
    <div class="mb-4">
        <p class="text-xs text-muted uppercase tracking-wide mb-1">Service of Interest</p>
        <span class="px-2 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full">{{ $message->service }}</span>
    </div>
    @endif

    <div>
        <p class="text-xs text-muted uppercase tracking-wide mb-2">Message</p>
        <p class="text-sm text-dark whitespace-pre-line leading-relaxed">{{ $message->message }}</p>
    </div>

    <div class="mt-6 pt-5 border-t border-slate-100">
        <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: Your message to ' . config('app.name')) }}" class="btn-primary">Reply by Email</a>
    </div>
</div>

@endsection
