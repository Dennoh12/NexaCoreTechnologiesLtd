@extends('layouts.client')
@section('title', 'Messages')
@section('page-title', 'Messages')

@section('content')

<div class="card-flush flex flex-col h-[calc(100dvh-9.5rem)] sm:h-[calc(100dvh-11rem)] min-h-[420px]">
    {{-- Header --}}
    <div class="flex items-center gap-3 px-4 sm:px-6 py-4 border-b border-slate-100 flex-shrink-0">
        <div class="relative flex-shrink-0">
            <img src="{{ $admin->profile_photo_url }}" alt="" class="w-11 h-11 rounded-full object-cover">
            <span class="absolute bottom-0 right-0 w-3 h-3 bg-emerald-400 rounded-full ring-2 ring-white"></span>
        </div>
        <div class="min-w-0 flex-1">
            <p class="font-semibold text-dark truncate">{{ $admin->name }}</p>
            <p class="text-xs text-emerald-600 font-medium truncate">Support team<span class="hidden sm:inline"> · usually replies within a few hours</span></p>
        </div>
    </div>

    {{-- Messages --}}
    <div id="messages-container" class="flex-1 overflow-y-auto px-4 sm:px-6 py-5 space-y-4 bg-slate-50/60"
         data-channel="{{ \App\Models\Message::channelFor(auth()->id(), $admin->id) }}"
         data-user-id="{{ auth()->id() }}"
         data-avatar="{{ $admin->profile_photo_url }}"
         data-mark-read-url="{{ route('client.messages.markRead') }}">
        @forelse($messages as $message)
        @php $mine = $message->sender_id === auth()->id(); @endphp
        @if($loop->first || !$message->created_at->isSameDay($messages[$loop->index - 1]->created_at))
        <div class="flex justify-center">
            <span class="px-3 py-1 rounded-full bg-white ring-1 ring-slate-200 text-[11px] font-medium text-muted">
                {{ $message->created_at->isToday() ? 'Today' : ($message->created_at->isYesterday() ? 'Yesterday' : $message->created_at->format('M j, Y')) }}
            </span>
        </div>
        @endif
        <div class="{{ $mine ? 'flex justify-end' : 'flex items-end gap-2' }}">
            @unless($mine)
            <img src="{{ $admin->profile_photo_url }}" alt="" class="w-7 h-7 rounded-full object-cover flex-shrink-0">
            @endunless
            <div class="{{ $mine ? 'chat-bubble-right' : 'chat-bubble-left' }}">
                @if($message->body)
                <p class="text-sm whitespace-pre-line">{{ $message->body }}</p>
                @endif
                @if($message->file_path)
                <a href="{{ $message->attachment_url }}" target="_blank" rel="noopener"
                   class="mt-1 flex items-center gap-2 text-xs font-medium {{ $mine ? 'text-white/90 hover:text-white' : 'text-primary hover:text-accent' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13"/></svg>
                    <span class="truncate underline underline-offset-2">{{ $message->file_name ?? 'Attachment' }}</span>
                </a>
                @endif
                <p class="mt-1 flex items-center justify-end gap-1 text-[11px] {{ $mine ? 'text-white/70' : 'text-muted' }}">
                    {{ $message->created_at->format('H:i') }}
                    @if($mine && $message->is_read)
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-label="Read"><path stroke-linecap="round" stroke-linejoin="round" d="M2 13l4 4L16 7M9 16l1 1L20 7"/></svg>
                    @endif
                </p>
            </div>
        </div>
        @empty
        <div class="h-full flex flex-col items-center justify-center text-center px-6">
            <div class="empty-state-icon bg-primary/10 text-primary">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
            </div>
            <p class="font-medium text-dark">Start the conversation</p>
            <p class="mt-1 text-sm text-muted max-w-xs">Ask a question, share an update or send a file and our team will get back to you shortly.</p>
        </div>
        @endforelse
    </div>

    {{-- Composer --}}
    <form method="POST" action="{{ route('client.messages.store') }}" enctype="multipart/form-data"
          class="px-3 sm:px-5 py-3 border-t border-slate-100 flex-shrink-0 bg-white" x-data="{ fileName: '' }">
        @csrf
        <div x-show="fileName" x-cloak class="mb-2 inline-flex items-center gap-2 max-w-full rounded-lg bg-primary/5 text-primary text-xs font-medium px-3 py-1.5">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32"/></svg>
            <span class="truncate" x-text="fileName"></span>
            <button type="button" class="text-primary/70 hover:text-primary" @click="fileName=''; $refs.file.value=''" aria-label="Remove attachment">&times;</button>
        </div>
        <div class="flex items-end gap-2">
            <label class="btn-icon w-11 h-11 cursor-pointer flex-shrink-0" title="Attach a file">
                <input x-ref="file" type="file" name="file" class="sr-only" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg,.zip"
                       @change="fileName = $event.target.files[0]?.name || ''">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13"/></svg>
            </label>
            <textarea name="body" rows="1" placeholder="Write a message…" aria-label="Message"
                      class="input resize-none flex-1 min-w-0 max-h-40 py-3"
                      @input="$el.style.height='auto'; $el.style.height=$el.scrollHeight+'px'"
                      @keydown.enter="if (!$event.shiftKey) { $event.preventDefault(); $el.closest('form').requestSubmit() }"></textarea>
            <button type="submit" class="btn-primary w-11 h-11 p-0 flex-shrink-0" aria-label="Send">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
            </button>
        </div>
        <p class="hidden sm:block mt-1.5 text-[11px] text-slate-400">Enter to send · Shift + Enter for a new line · Max 10 MB per file</p>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => window.initChat(document.getElementById('messages-container')));
</script>
@endpush

@endsection
