<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#1D4ED8">
    <title>@yield('title', 'Client Portal') — NexaCore Technologies</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-full bg-slate-50" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">

@php
    $user = auth()->user();
    $unreadMessages = \App\Models\Message::where('receiver_id', $user->id)->where('is_read', false)->count();
    $notifCount = $user->customNotifications()->where('is_read', false)->count();
    $links = [
        ['route' => 'client.dashboard', 'label' => 'Dashboard', 'pattern' => 'client.dashboard', 'icon' => 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
        ['route' => 'client.projects.index', 'label' => 'My Projects', 'pattern' => 'client.projects*', 'icon' => 'M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z'],
        ['route' => 'client.messages.index', 'label' => 'Messages', 'pattern' => 'client.messages*', 'count' => $unreadMessages, 'icon' => 'M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z'],
        ['route' => 'client.documents.index', 'label' => 'Documents', 'pattern' => 'client.documents*', 'icon' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
        ['route' => 'client.invoices.index', 'label' => 'Invoices', 'pattern' => 'client.invoices*', 'icon' => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z'],
        ['route' => 'client.notifications', 'label' => 'Notifications', 'pattern' => 'client.notifications', 'count' => $notifCount, 'icon' => 'M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0'],
        ['route' => 'client.profile.index', 'label' => 'Profile Settings', 'pattern' => 'client.profile*', 'icon' => 'M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z'],
    ];
@endphp

<div x-cloak x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
     class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden"></div>

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
       class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-slate-200/70 flex flex-col transform transition-transform duration-300 ease-out lg:translate-x-0 -translate-x-full">
    <div class="h-16 flex items-center justify-between px-5 border-b border-slate-100">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary to-sky-500 flex items-center justify-center shadow-md shadow-primary/30">
                <span class="text-white font-bold">N</span>
            </span>
            <span class="font-bold text-dark">NexaCore<span class="text-primary">Tech</span></span>
        </a>
        <button @click="sidebarOpen = false" class="lg:hidden btn-icon -mr-2" aria-label="Close menu">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 py-5">
        <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Client Portal</p>
        <div class="space-y-0.5">
            @foreach($links as $link)
            <a href="{{ route($link['route']) }}" class="sidebar-link {{ request()->routeIs($link['pattern']) ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $link['icon'] }}"/></svg>
                <span class="flex-1 truncate">{{ $link['label'] }}</span>
                @if(($link['count'] ?? 0) > 0)
                    <span class="min-w-[1.25rem] h-5 px-1.5 rounded-full bg-primary text-white text-[11px] font-semibold flex items-center justify-center">{{ $link['count'] > 99 ? '99+' : $link['count'] }}</span>
                @endif
            </a>
            @endforeach
        </div>

        <div class="mt-8 mx-1 rounded-2xl bg-gradient-to-br from-primary to-indigo-600 p-4 text-white">
            <p class="text-sm font-semibold">Need something new?</p>
            <p class="mt-1 text-xs text-blue-100 leading-relaxed">Tell us about your next project and get a free quote.</p>
            <a href="{{ route('quote') }}" class="mt-3 inline-flex items-center gap-1.5 rounded-lg bg-white/15 hover:bg-white/25 px-3 py-1.5 text-xs font-semibold transition-colors">
                Request a quote
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>
    </nav>

    <div class="p-3 border-t border-slate-100">
        <div class="flex items-center gap-3 p-2">
            <img src="{{ $user->profile_photo_url }}" alt="" class="w-9 h-9 rounded-full object-cover">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-dark truncate">{{ $user->name }}</p>
                <p class="text-xs text-muted truncate">{{ $user->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-icon" title="Log out" aria-label="Log out">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                </button>
            </form>
        </div>
    </div>
</aside>

<div class="lg:pl-72 min-h-full flex flex-col">
    <header class="sticky top-0 z-30 h-16 bg-white/80 backdrop-blur-lg border-b border-slate-200/70">
        <div class="h-full flex items-center gap-3 px-4 sm:px-6 lg:px-8">
            <button @click="sidebarOpen = true" class="lg:hidden btn-icon -ml-2" aria-label="Open menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
            </button>

            <h1 class="flex-1 min-w-0 text-base sm:text-lg font-semibold text-dark truncate">@yield('page-title', 'Dashboard')</h1>

            <a href="{{ route('client.notifications') }}" class="relative btn-icon" aria-label="Notifications">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/></svg>
                @if($notifCount > 0)
                    <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 rounded-full bg-red-500 ring-2 ring-white"></span>
                @endif
            </a>

            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="flex items-center gap-2 p-1 pr-2 rounded-xl hover:bg-slate-100" aria-label="Account menu">
                    <img src="{{ $user->profile_photo_url }}" alt="" class="w-8 h-8 rounded-full object-cover">
                    <span class="hidden md:block text-sm font-medium text-dark max-w-[10rem] truncate">{{ $user->name }}</span>
                    <svg class="hidden sm:block w-4 h-4 text-muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-cloak x-show="open" @click.outside="open = false" x-transition.origin.top.right
                     class="absolute right-0 mt-2 w-60 bg-white rounded-2xl ring-1 ring-slate-900/5 shadow-xl shadow-slate-900/10 p-1.5 z-50">
                    <div class="px-3 py-2.5 border-b border-slate-100 mb-1">
                        <p class="text-sm font-semibold text-dark truncate">{{ $user->name }}</p>
                        <p class="text-xs text-muted truncate">{{ $user->email }}</p>
                    </div>
                    <a href="{{ route('client.profile.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-nexatext hover:bg-slate-50">Profile settings</a>
                    <a href="{{ route('home') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-nexatext hover:bg-slate-50">Public website</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-red-600 hover:bg-red-50">Log out</button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    @include('partials.flash')

    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>
