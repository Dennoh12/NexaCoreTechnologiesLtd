@extends('layouts.client')
@section('title', 'Messages')
@section('page-title', 'Messages')

@section('content')

<div class="card h-[calc(100vh-12rem)] flex flex-col" x-data="chat()">
    {{-- Header --}}
    <div class="flex items-center gap-3 p-4 border-b border-slate-100 flex-shrink-0">
        <div class="relative">
            <img src="{{ $admin->profile_photo_url }}" alt="Support" class="w-10 h-10 rounded-full">
            <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-400 rounded-full border-2 border-white"></span>
        </div>
        <div>
            <p class="font-semibold text-dark">{{ $admin->name }}</p>
            <p class="text-xs text-green-500 font-medium">Support Team • Online</p>
        </div>
    </div>

    {{-- Messages --}}
    <div id="messages-container" class="flex-1 overflow-y-auto p-4 space-y-3">
        @foreach($messages as $message)
        @if($message->sender_id === auth()->id())
        {{-- My message --}}
        <div class="flex justify-end">
            <div class="max-w-xs lg:max-w-md">
                @if($message->body)
                <div class="chat-bubble-right">{{ $message->body }}</div>
                @endif
                @if($message->file_path)
                <div class="chat-bubble-right mt-1 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                    <span class="text-xs">{{ $message->file_name }}</span>
                </div>
                @endif
                <p class="text-xs text-muted text-right mt-1">
                    {{ $message->created_at->format('H:i') }}
                    @if($message->is_read)
                    <svg class="w-3 h-3 inline text-blue-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5z" clip-rule="evenodd"/></svg>
                    @endif
                </p>
            </div>
        </div>
        @else
        {{-- Admin message --}}
        <div class="flex items-start gap-2">
            <img src="{{ $admin->profile_photo_url }}" alt="{{ $admin->name }}" class="w-8 h-8 rounded-full flex-shrink-0">
            <div class="max-w-xs lg:max-w-md">
                @if($message->body)
                <div class="chat-bubble-left">{{ $message->body }}</div>
                @endif
                @if($message->file_path)
                <div class="chat-bubble-left mt-1">
                    <a href="{{ asset('storage/' . $message->file_path) }}" target="_blank" class="flex items-center gap-2 text-xs text-primary hover:underline">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                        {{ $message->file_name ?? 'Attachment' }}
                    </a>
                </div>
                @endif
                <p class="text-xs text-muted mt-1">{{ $message->created_at->format('H:i') }}</p>
            </div>
        </div>
        @endif
        @endforeach
    </div>

    {{-- Input --}}
    <div class="p-4 border-t border-slate-100 flex-shrink-0">
        <form method="POST" action="{{ route('client.messages.store') }}" enctype="multipart/form-data" class="flex items-end gap-2">
            @csrf
            <div class="flex-1">
                <textarea name="body" rows="1" placeholder="Type your message..."
                          class="input resize-none"
                          @keydown.enter.prevent="$el.closest('form').requestSubmit()"></textarea>
            </div>
            <label class="p-2 text-muted hover:text-primary cursor-pointer transition-colors">
                <input type="file" name="file" class="hidden" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg,.zip">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
            </label>
            <button type="submit" class="p-2 bg-primary text-white rounded-lg hover:bg-accent transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
function chat() {
    return {
        init() {
            const container = document.getElementById('messages-container');
            if (container) container.scrollTop = container.scrollHeight;
        }
    }
}
</script>
@endpush

@endsection
