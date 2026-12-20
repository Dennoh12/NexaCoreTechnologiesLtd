@extends('layouts.client')
@section('title', 'Notifications')
@section('page-title', 'Notifications')

@section('content')
@php
    $types = [
        'project' => ['bg-blue-50 text-blue-600', 'M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z'],
        'invoice' => ['bg-amber-50 text-amber-600', 'M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185z'],
        'message' => ['bg-emerald-50 text-emerald-600', 'M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z'],
    ];
    $default = ['bg-slate-100 text-slate-500', 'M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0'];
@endphp

<div class="max-w-3xl mx-auto">
    <div class="page-header">
        <div>
            <h2>Notifications</h2>
            <p>Updates about your projects, invoices and messages.</p>
        </div>
        @if($notifications->count() > 0)
        <form method="POST" action="{{ route('client.notifications.readAll') }}">
            @csrf
            <button type="submit" class="btn-secondary btn-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                Mark all as read
            </button>
        </form>
        @endif
    </div>

    <div class="card-flush">
        @if($notifications->count() > 0)
        <ul class="divide-y divide-slate-100">
            @foreach($notifications as $notif)
            @php [$tone, $icon] = $types[$notif->type] ?? $default; @endphp
            <li class="relative flex items-start gap-4 px-5 sm:px-6 py-4 {{ $notif->is_read ? '' : 'bg-primary/[0.03]' }}">
                <span class="w-10 h-10 rounded-xl {{ $tone }} flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                </span>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-3">
                        <p class="text-sm {{ $notif->is_read ? 'font-medium text-slate-700' : 'font-semibold text-dark' }}">{{ $notif->title }}</p>
                        <time class="text-xs text-muted whitespace-nowrap" datetime="{{ $notif->created_at->toIso8601String() }}">{{ $notif->created_at->diffForHumans(null, true) }}</time>
                    </div>
                    <p class="mt-0.5 text-sm text-muted break-words">{{ $notif->body }}</p>
                </div>
                @unless($notif->is_read)
                <span class="absolute left-2 top-1/2 -translate-y-1/2 w-1.5 h-1.5 rounded-full bg-primary" aria-label="Unread"></span>
                @endunless
            </li>
            @endforeach
        </ul>
        @if($notifications->hasPages())
        <div class="px-5 sm:px-6 py-4 border-t border-slate-100">{{ $notifications->links() }}</div>
        @endif
        @else
        <div class="empty-state">
            <div class="empty-state-icon">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $default[1] }}"/></svg>
            </div>
            <p class="font-medium text-dark">You're all caught up</p>
            <p class="mt-1 text-sm text-muted">New notifications will show up here.</p>
        </div>
        @endif
    </div>
</div>

@endsection
