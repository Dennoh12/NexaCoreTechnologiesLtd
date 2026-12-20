@php
    $pageTitle = $attributes->get('title', 'Account');
    $heading = $attributes->get('heading');
    $subheading = $attributes->get('subheading');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#0F172A">
    <title>{{ $pageTitle }} — NexaCore Technologies Ltd</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white">
<div class="min-h-screen lg:grid lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)] xl:grid-cols-2">

    {{-- Brand panel (desktop) --}}
    <aside class="hidden lg:flex relative flex-col justify-between overflow-hidden bg-dark text-white p-12 xl:p-16">
        <div class="absolute inset-0 bg-grid opacity-60"></div>
        <div class="absolute -top-32 -left-32 w-[28rem] h-[28rem] rounded-full bg-primary/40 blur-3xl"></div>
        <div class="absolute -bottom-40 -right-24 w-[26rem] h-[26rem] rounded-full bg-sky-500/20 blur-3xl"></div>

        <a href="{{ route('home') }}" class="relative inline-flex items-center gap-2.5">
            <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary to-sky-500 flex items-center justify-center shadow-lg shadow-primary/40"><span class="font-bold text-lg">N</span></span>
            <span class="font-bold text-xl tracking-tight">NexaCore<span class="text-sky-400">Tech</span></span>
        </a>

        <div class="relative max-w-md">
            <span class="eyebrow text-sky-400">Client Portal</span>
            <h2 class="mt-4 text-3xl xl:text-4xl font-bold tracking-tight leading-tight">Everything about your project, in one place.</h2>
            <p class="mt-4 text-slate-300 leading-relaxed">Track progress and milestones, chat with our team, download documents and pay invoices with M-Pesa — any time, from any device.</p>
            <ul class="mt-8 space-y-3 text-sm text-slate-200">
                @foreach(['Live project progress & milestones', 'Direct messaging with your project team', 'Secure documents and instant M-Pesa payments'] as $point)
                <li class="flex items-center gap-3">
                    <span class="w-6 h-6 rounded-full bg-primary/30 ring-1 ring-primary/50 flex items-center justify-center flex-shrink-0">
                        <svg class="w-3.5 h-3.5 text-sky-300" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    {{ $point }}
                </li>
                @endforeach
            </ul>
        </div>

        <p class="relative text-xs text-slate-500">&copy; {{ date('Y') }} NexaCore Technologies Ltd</p>
    </aside>

    {{-- Form panel --}}
    <main class="relative flex flex-col min-h-screen bg-background lg:bg-white">
        <div class="flex items-center justify-between px-4 sm:px-8 h-16 lg:h-20">
            <a href="{{ route('home') }}" class="lg:invisible inline-flex items-center gap-2">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary to-sky-500 flex items-center justify-center shadow-md shadow-primary/30"><span class="text-white font-bold">N</span></span>
                <span class="font-bold text-dark text-lg tracking-tight">NexaCore<span class="text-primary">Tech</span></span>
            </a>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-muted hover:text-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                <span class="hidden sm:inline">Back to website</span><span class="sm:hidden">Website</span>
            </a>
        </div>

        <div class="flex-1 flex items-center justify-center px-4 sm:px-8 py-8 lg:py-12">
            <div class="w-full {{ $attributes->get('wide') ? 'max-w-xl' : 'max-w-md' }}">
                <div class="bg-white rounded-3xl border border-slate-200/70 shadow-xl shadow-slate-900/[0.04] p-6 sm:p-10 lg:border-0 lg:shadow-none lg:p-0">
                    @if($heading)
                    <div class="mb-8">
                        <h1 class="text-2xl sm:text-3xl font-bold text-dark tracking-tight">{{ $heading }}</h1>
                        @if($subheading)<p class="mt-2 text-sm sm:text-base text-muted">{{ $subheading }}</p>@endif
                    </div>
                    @endif

                    @if(session('status'))
                        <div class="flex items-start gap-3 rounded-xl bg-emerald-50 ring-1 ring-inset ring-emerald-200 text-emerald-800 px-4 py-3 mb-6 text-sm">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ session('status') === 'verification-link-sent' ? 'A new verification link has been sent to your email address.' : session('status') }}</span>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="flex items-start gap-3 rounded-xl bg-red-50 ring-1 ring-inset ring-red-200 text-red-800 px-4 py-3 mb-6 text-sm">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    {{ $slot }}
                </div>

                @isset($footer)
                <div class="mt-6 text-center text-sm text-muted">{{ $footer }}</div>
                @endisset
            </div>
        </div>
    </main>
</div>
</body>
</html>
