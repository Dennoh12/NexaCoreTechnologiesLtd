<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NexaCore Technologies Ltd') — Empowering Businesses Through Technology</title>
    <meta name="description" content="@yield('description', 'NexaCore Technologies Ltd — Kenya\'s trusted IT partner for web development, software development, mobile apps, hosting, IT support and more.')">
    <meta property="og:title" content="@yield('title', 'NexaCore Technologies Ltd')">
    <meta property="og:description" content="@yield('description', 'Kenya\'s trusted IT partner')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-background" x-data="{}">

{{-- Navbar --}}
<nav class="bg-white border-b border-slate-100 sticky top-0 z-50" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-9 h-9 bg-primary rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold text-lg">N</span>
                </div>
                <span class="font-bold text-dark text-lg">NexaCore<span class="text-primary">Tech</span></span>
            </a>

            {{-- Desktop Nav --}}
            <div class="hidden md:flex items-center gap-1">
                <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-nexatext hover:bg-slate-50 hover:text-primary transition-colors {{ request()->routeIs('home') ? 'text-primary' : '' }}">Home</a>
                <a href="{{ route('about') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-nexatext hover:bg-slate-50 hover:text-primary transition-colors {{ request()->routeIs('about') ? 'text-primary' : '' }}">About</a>
                <a href="{{ route('services') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-nexatext hover:bg-slate-50 hover:text-primary transition-colors {{ request()->routeIs('services') ? 'text-primary' : '' }}">Services</a>
                <a href="{{ route('portfolio') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-nexatext hover:bg-slate-50 hover:text-primary transition-colors {{ request()->routeIs('portfolio*') ? 'text-primary' : '' }}">Portfolio</a>
                <a href="{{ route('blog') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-nexatext hover:bg-slate-50 hover:text-primary transition-colors {{ request()->routeIs('blog*') ? 'text-primary' : '' }}">Blog</a>
                <a href="{{ route('contact') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-nexatext hover:bg-slate-50 hover:text-primary transition-colors {{ request()->routeIs('contact') ? 'text-primary' : '' }}">Contact</a>
            </div>

            {{-- Right side --}}
            <div class="hidden md:flex items-center gap-3">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('client.dashboard') }}"
                       class="px-4 py-2 text-sm font-medium text-primary border border-primary rounded-lg hover:bg-primary hover:text-white transition-colors">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-nexatext hover:text-primary transition-colors">Login</a>
                    <a href="{{ route('quote') }}" class="btn-primary btn-sm">Get a Free Quote</a>
                @endauth
            </div>

            {{-- Mobile menu button --}}
            <button @click="open = !open" class="md:hidden p-2 rounded-lg text-nexatext hover:bg-slate-100">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="open" x-transition class="md:hidden border-t border-slate-100 bg-white px-4 py-3 space-y-1">
        <a href="{{ route('home') }}" class="block px-4 py-2 rounded-lg text-sm font-medium text-nexatext hover:bg-slate-50 hover:text-primary">Home</a>
        <a href="{{ route('about') }}" class="block px-4 py-2 rounded-lg text-sm font-medium text-nexatext hover:bg-slate-50 hover:text-primary">About</a>
        <a href="{{ route('services') }}" class="block px-4 py-2 rounded-lg text-sm font-medium text-nexatext hover:bg-slate-50 hover:text-primary">Services</a>
        <a href="{{ route('portfolio') }}" class="block px-4 py-2 rounded-lg text-sm font-medium text-nexatext hover:bg-slate-50 hover:text-primary">Portfolio</a>
        <a href="{{ route('blog') }}" class="block px-4 py-2 rounded-lg text-sm font-medium text-nexatext hover:bg-slate-50 hover:text-primary">Blog</a>
        <a href="{{ route('contact') }}" class="block px-4 py-2 rounded-lg text-sm font-medium text-nexatext hover:bg-slate-50 hover:text-primary">Contact</a>
        <div class="pt-2 border-t border-slate-100 flex gap-2">
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('client.dashboard') }}" class="flex-1 text-center btn-secondary btn-sm">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="flex-1 text-center btn-secondary btn-sm">Login</a>
                <a href="{{ route('quote') }}" class="flex-1 text-center btn-primary btn-sm">Get Quote</a>
            @endauth
        </div>
    </div>
</nav>

{{-- Flash Messages --}}
@if(session('success'))
    <div data-flash class="fixed top-20 right-4 z-50 max-w-sm bg-green-600 text-white px-4 py-3 rounded-lg shadow-lg flex items-center gap-2">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div data-flash class="fixed top-20 right-4 z-50 max-w-sm bg-red-600 text-white px-4 py-3 rounded-lg shadow-lg flex items-center gap-2">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        {{ session('error') }}
    </div>
@endif

{{-- Page Content --}}
@yield('content')

{{-- Footer --}}
<footer class="bg-dark text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            {{-- Company --}}
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-9 h-9 bg-primary rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-lg">N</span>
                    </div>
                    <span class="font-bold text-lg">NexaCore<span class="text-primary">Tech</span></span>
                </div>
                <p class="text-slate-400 text-sm leading-relaxed">Empowering Kenyan businesses through cutting-edge technology solutions. Your trusted IT partner.</p>
                <div class="flex gap-3 mt-4">
                    <a href="#" class="w-9 h-9 bg-slate-800 hover:bg-primary rounded-lg flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="#" class="w-9 h-9 bg-slate-800 hover:bg-primary rounded-lg flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                    </a>
                    <a href="#" class="w-9 h-9 bg-slate-800 hover:bg-primary rounded-lg flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                </div>
            </div>

            {{-- Services --}}
            <div>
                <h4 class="font-semibold text-white mb-4">Our Services</h4>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li><a href="{{ route('services') }}" class="hover:text-white transition-colors">Web Development</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-white transition-colors">Mobile App Development</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-white transition-colors">Software Development</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-white transition-colors">Web Hosting</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-white transition-colors">IT Support</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-white transition-colors">Networking & Infrastructure</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-white transition-colors">Cybersecurity</a></li>
                </ul>
            </div>

            {{-- Quick Links --}}
            <div>
                <h4 class="font-semibold text-white mb-4">Quick Links</h4>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">About Us</a></li>
                    <li><a href="{{ route('portfolio') }}" class="hover:text-white transition-colors">Portfolio</a></li>
                    <li><a href="{{ route('blog') }}" class="hover:text-white transition-colors">Blog</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Contact Us</a></li>
                    <li><a href="{{ route('quote') }}" class="hover:text-white transition-colors">Get a Free Quote</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Client Login</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-white transition-colors">Register</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <h4 class="font-semibold text-white mb-4">Contact Info</h4>
                <ul class="space-y-3 text-sm text-slate-400">
                    @php
                        $footerAddress = \App\Models\Setting::get('address','') . ((\App\Models\Setting::get('city','')) ? ', '.\App\Models\Setting::get('city','') : '') . ((\App\Models\Setting::get('country','')) ? ', '.\App\Models\Setting::get('country','') : '');
                        $footerAddress = trim($footerAddress, ', ') ?: 'Nairobi, Kenya';
                    @endphp
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 mt-0.5 text-primary flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $footerAddress }}
                    </li>
                    @if(\App\Models\Setting::get('contact_phone'))
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-primary flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        {{ \App\Models\Setting::get('contact_phone') }}
                    </li>
                    @endif
                    @if(\App\Models\Setting::get('contact_email'))
                    <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-primary flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        {{ \App\Models\Setting::get('contact_email') }}
                    </li>
                    @endif
                    @if(\App\Models\Setting::get('business_hours'))
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 mt-0.5 text-primary flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {!! nl2br(e(\App\Models\Setting::get('business_hours'))) !!}
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
    <div class="border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row justify-between items-center gap-2 text-sm text-slate-500">
            <p>&copy; {{ date('Y') }} NexaCore Technologies Ltd. All rights reserved.</p>
            <p>Built with <span class="text-primary">❤</span> in Kenya</p>
        </div>
    </div>
</footer>

@stack('scripts')
</body>
</html>
