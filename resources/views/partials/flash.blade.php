{{-- Toast notifications for session flash messages and validation errors --}}
@php
    $toasts = [];
    if (session('success')) $toasts[] = ['type' => 'success', 'text' => session('success')];
    if (session('error'))   $toasts[] = ['type' => 'error',   'text' => session('error')];
    if (isset($errors) && $errors->any() && ($showErrors ?? false)) $toasts[] = ['type' => 'error', 'text' => 'Please correct the highlighted fields and try again.'];
@endphp

@if($toasts)
<div class="fixed z-[60] top-4 inset-x-4 sm:inset-x-auto sm:right-6 sm:top-6 sm:w-96 space-y-3 pointer-events-none" aria-live="polite">
    @foreach($toasts as $toast)
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 6000)" x-show="show"
         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2 sm:translate-y-0 sm:translate-x-4"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-end="opacity-0"
         class="pointer-events-auto flex items-start gap-3 rounded-2xl bg-white p-4 shadow-xl shadow-slate-900/10 ring-1 ring-slate-900/5">
        @if($toast['type'] === 'success')
            <span class="flex-shrink-0 w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </span>
        @else
            <span class="flex-shrink-0 w-8 h-8 rounded-full bg-red-50 text-red-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
            </span>
        @endif
        <p class="flex-1 pt-1 text-sm font-medium text-dark">{{ $toast['text'] }}</p>
        <button type="button" @click="show = false" class="flex-shrink-0 p-1 rounded-lg text-slate-400 hover:text-dark hover:bg-slate-100" aria-label="Dismiss">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    @endforeach
</div>
@endif
