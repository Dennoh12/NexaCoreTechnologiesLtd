@extends('layouts.admin')
@section('title', 'Messages — ' . $client->name)
@section('page-title', 'Messages')

@section('content')

<div class="grid lg:grid-cols-3 gap-6 h-[calc(100vh-10rem)]">
    {{-- Conversation List --}}
    <div class="card overflow-y-auto">
        <h3 class="font-semibold text-dark mb-4">Conversations</h3>
        <div class="space-y-1">
            @foreach($conversations as $conv)
            <a href="{{ route('admin.messages.show', $conv->id) }}"
               class="flex items-center gap-3 p-3 rounded-lg hover:bg-slate-50 transition-colors {{ $conv->id === $client->id ? 'bg-primary/5 border border-primary/20' : '' }}">
                <img src="{{ $conv->profile_photo_url }}" alt="{{ $conv->name }}" class="w-10 h-10 rounded-full object-cover flex-shrink-0">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between">
                        <p class="font-medium text-dark text-sm truncate">{{ $conv->name }}</p>
                        @if($conv->unreadCount > 0)
                        <span class="w-5 h-5 bg-primary rounded-full text-white text-xs flex items-center justify-center flex-shrink-0">{{ $conv->unreadCount }}</span>
                        @endif
                    </div>
                    <p class="text-xs text-muted truncate">{{ $conv->lastMessage?->body ?? 'No messages' }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>

    {{-- Chat Area --}}
    <div class="lg:col-span-2 card flex flex-col p-0 overflow-hidden">
        {{-- Header --}}
        <div class="flex items-center gap-3 p-4 border-b border-slate-100">
            <img src="{{ $client->profile_photo_url }}" alt="{{ $client->name }}" class="w-10 h-10 rounded-full object-cover">
            <div>
                <p class="font-semibold text-dark">{{ $client->name }}</p>
                <p class="text-xs text-muted">{{ $client->email }}</p>
            </div>
            <div class="ml-auto">
                <a href="{{ route('admin.clients.show', $client) }}" class="btn-secondary btn-sm">View Profile</a>
            </div>
        </div>

        {{-- Messages --}}
        <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-3"
             data-channel="{{ \App\Models\Message::channelFor(auth()->id(), $client->id) }}"
             data-user-id="{{ auth()->id() }}"
             data-avatar="{{ $client->profile_photo_url }}"
             data-mark-read-url="{{ route('admin.messages.markRead') }}">
            @foreach($messages as $msg)
            @if($msg->sender_id === auth()->id())
            <div class="flex justify-end">
                <div class="chat-bubble-right">
                    <p class="text-sm">{{ $msg->body }}</p>
                    @if($msg->file_path)
                    <a href="{{ $msg->attachment_url }}" class="text-xs underline opacity-80 block mt-1">📎 {{ $msg->file_name }}</a>
                    @endif
                    <p class="text-xs opacity-70 mt-1">{{ $msg->created_at->format('H:i') }}</p>
                </div>
            </div>
            @else
            <div class="flex items-end gap-2">
                <img src="{{ $client->profile_photo_url }}" class="w-7 h-7 rounded-full object-cover flex-shrink-0">
                <div class="chat-bubble-left">
                    <p class="text-sm">{{ $msg->body }}</p>
                    @if($msg->file_path)
                    <a href="{{ $msg->attachment_url }}" class="text-xs underline opacity-80 block mt-1">📎 {{ $msg->file_name }}</a>
                    @endif
                    <p class="text-xs opacity-70 mt-1">{{ $msg->created_at->format('H:i') }}</p>
                </div>
            </div>
            @endif
            @endforeach
        </div>

        {{-- Input --}}
        <div class="border-t border-slate-100 p-4">
            <form method="POST" action="{{ route('admin.messages.store') }}" enctype="multipart/form-data" class="flex items-end gap-2">
                @csrf
                <input type="hidden" name="receiver_id" value="{{ $client->id }}">
                <div class="flex-1">
                    <textarea name="body" rows="2" placeholder="Type a message..." class="input resize-none"></textarea>
                </div>
                <div class="flex flex-col gap-2">
                    <label class="cursor-pointer text-muted hover:text-primary">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                        <input type="file" name="file" class="hidden">
                    </label>
                    <button type="submit" class="btn-primary btn-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => window.initChat(document.getElementById('chat-messages')));
</script>
@endpush

@endsection
