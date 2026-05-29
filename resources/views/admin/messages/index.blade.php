@extends('layouts.admin')
@section('title', 'Messages')
@section('page-title', 'Messages')

@section('content')

<div class="grid lg:grid-cols-3 gap-6 h-[calc(100vh-10rem)]">
    {{-- Conversation List --}}
    <div class="card overflow-y-auto">
        <h3 class="font-semibold text-dark mb-4">Conversations</h3>
        @if($conversations->count() > 0)
        <div class="space-y-1">
            @foreach($conversations as $client)
            <a href="{{ route('admin.messages.show', $client->id) }}"
               class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 transition-colors">
                <img src="{{ $client->profile_photo_url }}" alt="{{ $client->name }}" class="w-10 h-10 rounded-full object-cover flex-shrink-0">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between">
                        <p class="font-medium text-dark text-sm truncate">{{ $client->name }}</p>
                        @if($client->unreadCount > 0)
                        <span class="w-5 h-5 bg-primary rounded-full text-white text-xs flex items-center justify-center flex-shrink-0">{{ $client->unreadCount }}</span>
                        @endif
                    </div>
                    <p class="text-xs text-muted truncate">{{ $client->lastMessage?->body ?? 'No messages yet' }}</p>
                </div>
            </a>
            @endforeach
        </div>
        @else
        <p class="text-sm text-muted text-center py-8">No conversations yet.</p>
        @endif
    </div>

    {{-- Chat Placeholder --}}
    <div class="lg:col-span-2 card flex flex-col">
        <div class="flex items-center justify-center h-full text-muted">
            <div class="text-center">
                <svg class="w-16 h-16 text-muted/20 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                <p class="text-sm">Select a conversation to view messages</p>
            </div>
        </div>
    </div>
</div>

@endsection
