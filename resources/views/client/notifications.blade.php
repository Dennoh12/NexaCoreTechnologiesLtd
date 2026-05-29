@extends('layouts.client')
@section('title', 'Notifications')
@section('page-title', 'Notifications')

@section('content')

<div class="max-w-2xl mx-auto">
    <div class="card">
        <div class="flex items-center justify-between mb-5">
            <h3 class="font-semibold text-dark">All Notifications</h3>
            <form method="POST" action="{{ route('client.notifications.readAll') }}">
                @csrf
                <button type="submit" class="text-xs text-primary hover:underline">Mark all as read</button>
            </form>
        </div>

        @if($notifications->count() > 0)
        <div class="space-y-2">
            @foreach($notifications as $notif)
            <div class="flex items-start gap-3 p-3 rounded-lg {{ !$notif->is_read ? 'bg-blue-50 border border-blue-100' : 'hover:bg-slate-50' }}">
                <div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0
                    {{ $notif->type === 'project' ? 'bg-blue-100' :
                       ($notif->type === 'invoice' ? 'bg-yellow-100' :
                       ($notif->type === 'message' ? 'bg-green-100' : 'bg-slate-100')) }}">
                    <svg class="w-4 h-4 {{ $notif->type === 'project' ? 'text-blue-600' :
                       ($notif->type === 'invoice' ? 'text-yellow-600' :
                       ($notif->type === 'message' ? 'text-green-600' : 'text-muted')) }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        @if($notif->type === 'project')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        @elseif($notif->type === 'invoice')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        @else
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        @endif
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="font-medium text-dark text-sm">{{ $notif->title }}</p>
                    <p class="text-muted text-sm">{{ $notif->body }}</p>
                    <p class="text-xs text-muted mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                </div>
                @if(!$notif->is_read)
                <span class="w-2 h-2 bg-primary rounded-full flex-shrink-0 mt-2"></span>
                @endif
            </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $notifications->links() }}</div>
        @else
        <div class="text-center py-12">
            <svg class="w-14 h-14 text-muted/30 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            <p class="text-muted text-sm">No notifications yet.</p>
        </div>
        @endif
    </div>
</div>

@endsection
