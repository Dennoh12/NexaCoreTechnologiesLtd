<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $setting = fn ($key, $default = '') => \App\Models\Setting::get($key, $default);
        $siteName = 'NexaCore Technologies Ltd';
        $pageTitle = trim($__env->yieldContent('title'));
        $fullTitle = $pageTitle && $pageTitle !== 'Home' ? $pageTitle . ' | ' . $siteName : $siteName . ' | Web, Software & IT Solutions in Kenya';
        $metaDescription = trim($__env->yieldContent('description')) ?: "NexaCore Technologies Ltd, Kenya's trusted IT partner for web development, software development, mobile apps, hosting, IT support and more.";
        // Self-referencing canonical; keep ?page=N so paginated pages aren't folded into page 1. Other query strings are dropped.
        $page = (int) request()->query('page', 1);
        $canonical = url()->current() . ($page > 1 ? '?page=' . $page : '');
        $robots = trim($__env->yieldContent('robots')) ?: 'index, follow, max-image-preview:large, max-snippet:-1';
        $customOgImage = trim($__env->yieldContent('og_image'));
        // ?v=<mtime> makes WhatsApp/Facebook/LinkedIn fetch a fresh copy whenever the image file changes.
        $ogImage = $customOgImage ?: asset('images/og-share-v2.jpg');
        $ogType = trim($__env->yieldContent('og_type')) ?: 'website';

        $sameAs = array_values(array_filter([$setting('social_facebook'), $setting('social_twitter'), $setting('social_linkedin'), $setting('social_instagram')]));
        $twitterHandle = ($tw = $setting('social_twitter')) ? '@' . ltrim(parse_url($tw, PHP_URL_PATH) ?? '', '/') : null;
        $orgSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                array_filter([
                    '@type' => 'ProfessionalService',
                    '@id' => url('/') . '#organization',
                    'name' => $siteName,
                    'url' => url('/'),
                    'logo' => asset('images/nexacore-logo-square.png'),
                    'image' => asset('images/og-share-v2.jpg'),
                    'description' => $setting('about_short') ?: $metaDescription,
                    'slogan' => $setting('tagline') ?: null,
                    'email' => $setting('contact_email') ?: null,
                    'telephone' => $setting('contact_phone') ?: null,
                    'address' => array_filter([
                        '@type' => 'PostalAddress',
                        'streetAddress' => $setting('address') ?: null,
                        'addressLocality' => $setting('city') ?: 'Nairobi',
                        'addressCountry' => 'KE',
                    ]),
                    'areaServed' => [['@type' => 'Country', 'name' => 'Kenya'], ['@type' => 'Place', 'name' => 'East Africa']],
                    'priceRange' => 'KES',
                    'sameAs' => $sameAs ?: null,
                ]),
                [
                    '@type' => 'WebSite',
                    '@id' => url('/') . '#website',
                    'url' => url('/'),
                    'name' => $siteName,
                    'inLanguage' => 'en-KE',
                    'publisher' => ['@id' => url('/') . '#organization'],
                ],
            ],
        ];
    @endphp
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="{{ $robots }}">
    <meta name="theme-color" content="#0F172A">
    <link rel="canonical" href="{{ $canonical }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:locale" content="en_KE">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">
    @unless($customOgImage)<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta property="og:image:type" content="image/jpeg">@endunless
    <meta property="og:image:alt" content="{{ $pageTitle && $pageTitle !== 'Home' ? $pageTitle : $siteName }}">
    @stack('meta')
    <meta name="twitter:card" content="summary_large_image">
    @if($twitterHandle && $twitterHandle !== '@')<meta name="twitter:site" content="{{ $twitterHandle }}">@endif
    <meta name="twitter:title" content="{{ $fullTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
    <link rel="alternate" type="application/rss+xml" title="{{ $siteName }} Blog" href="{{ route('blog.feed') }}">
    <script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @stack('schema')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-white">

@php
    $navLinks = [
        ['route' => 'home', 'label' => 'Home', 'pattern' => 'home'],
        ['route' => 'about', 'label' => 'About', 'pattern' => 'about'],
        ['route' => 'services', 'label' => 'Services', 'pattern' => 'services'],
        ['route' => 'portfolio', 'label' => 'Portfolio', 'pattern' => 'portfolio*'],
        ['route' => 'blog', 'label' => 'Blog', 'pattern' => 'blog*'],
        ['route' => 'contact', 'label' => 'Contact', 'pattern' => 'contact'],
    ];
    $dashboardUrl = auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('client.dashboard')) : null;
@endphp

<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[70] btn-primary">Skip to content</a>

@include('partials.announcement-bar')

{{-- Navbar --}}
<header x-data="{ open: false, scrolled: false }" x-init="scrolled = window.scrollY > 8"
        @scroll.window="scrolled = window.scrollY > 8" @keydown.escape.window="open = false"
        :class="scrolled || open ? 'bg-white/90 backdrop-blur-lg shadow-[0_1px_0_rgba(15,23,42,0.06)]' : 'bg-white'"
        class="sticky top-0 z-50 transition-all duration-300">
    <nav class="container-site">
        <div class="flex items-center justify-between h-16 lg:h-[72px]">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 flex-shrink-0" aria-label="NexaCore Technologies home">
                <x-brand-mark class="h-10" />
                <span class="font-bold text-dark text-lg tracking-tight">NexaCore<span class="text-primary">Tech</span></span>
            </a>

            <div class="hidden lg:flex items-center gap-1">
                @foreach($navLinks as $link)
                    @php $active = request()->routeIs($link['pattern']); @endphp
                    <a href="{{ route($link['route']) }}"
                       class="relative px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ $active ? 'text-primary' : 'text-slate-600 hover:text-dark hover:bg-slate-50' }}"
                       @if($active) aria-current="page" @endif>
                        {{ $link['label'] }}
                        @if($active)<span class="absolute left-3.5 right-3.5 -bottom-[3px] h-0.5 rounded-full bg-primary"></span>@endif
                    </a>
                @endforeach
            </div>

            <div class="hidden lg:flex items-center gap-2">
                @auth
                    <a href="{{ $dashboardUrl }}" class="btn-secondary btn-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-2 text-sm font-medium text-slate-600 hover:text-dark">Client Login</a>
                    <a href="{{ route('quote') }}" class="btn-primary btn-sm">
                        Get a Free Quote
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                @endauth
            </div>

            <button @click="open = !open" class="lg:hidden btn-icon -mr-2" :aria-expanded="open.toString()" aria-label="Toggle menu">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                <svg x-cloak x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </nav>

    {{-- Mobile / tablet menu --}}
    <div x-cloak x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-end="opacity-0 -translate-y-2"
         class="lg:hidden absolute inset-x-0 top-full bg-white border-t border-slate-100 shadow-2xl shadow-slate-900/10 max-h-[calc(100dvh-4rem)] overflow-y-auto">
        <div class="container-site py-4 grid gap-1 sm:grid-cols-2">
            @foreach($navLinks as $link)
                @php $active = request()->routeIs($link['pattern']); @endphp
                <a href="{{ route($link['route']) }}"
                   class="flex items-center justify-between px-4 py-3 rounded-xl text-base font-medium {{ $active ? 'bg-primary/5 text-primary' : 'text-dark hover:bg-slate-50' }}">
                    {{ $link['label'] }}
                    <svg class="w-4 h-4 {{ $active ? 'text-primary' : 'text-slate-300' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                </a>
            @endforeach
        </div>
        <div class="container-site pb-5 pt-1 grid grid-cols-2 gap-3">
            @auth
                <a href="{{ $dashboardUrl }}" class="col-span-2 btn-primary">Go to Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn-secondary">Client Login</a>
                <a href="{{ route('quote') }}" class="btn-primary">Get a Quote</a>
            @endauth
        </div>
    </div>
</header>

@include('partials.flash')

<main id="main">
    @yield('content')
</main>

{{-- Footer --}}
@php
    $setting = fn ($key, $default = '') => \App\Models\Setting::get($key, $default);
    $footerAddress = trim(collect([$setting('address'), $setting('city'), $setting('country')])->filter()->implode(', ')) ?: 'Nairobi, Kenya';
    $socials = array_filter([
        'Facebook'  => [$setting('social_facebook'), 'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z'],
        'X'         => [$setting('social_twitter'), 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z'],
        'LinkedIn'  => [$setting('social_linkedin'), 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z'],
        'Instagram' => [$setting('social_instagram'), 'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z'],
    ], fn ($s) => filled($s[0]));
@endphp
<footer class="relative bg-dark text-white overflow-hidden">
    <div class="absolute inset-0 bg-grid opacity-40 pointer-events-none"></div>
    <div class="absolute -top-40 left-1/2 -translate-x-1/2 w-[700px] max-w-full h-80 bg-primary/20 blur-3xl rounded-full pointer-events-none"></div>

    {{-- CTA strip (pages that are themselves the CTA opt out with @section('hide_cta', true)) --}}
    @unless(View::hasSection('hide_cta'))
    <div class="relative container-site pt-14 sm:pt-16">
        <div class="rounded-3xl bg-gradient-to-br from-primary to-indigo-600 p-8 sm:p-10 lg:p-12 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 shadow-2xl shadow-primary/20">
            <div class="max-w-xl">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">Ready to build something great?</h2>
                <p class="mt-2 text-blue-100 text-sm sm:text-base">Tell us about your project and we'll get back to you within 24 hours with a free, no-obligation quote.</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 flex-shrink-0">
                <a href="{{ route('quote') }}" class="btn btn-lg bg-white text-primary hover:bg-blue-50 shadow-lg">Get a Free Quote</a>
                <a href="{{ route('contact') }}" class="btn btn-lg text-white ring-1 ring-inset ring-white/30 hover:bg-white/10">Talk to Us</a>
            </div>
        </div>
    </div>
    @endunless

    <div class="relative container-site py-14 sm:py-16">
        <div class="grid grid-cols-2 md:grid-cols-12 gap-x-6 gap-y-10">
            <div class="col-span-2 md:col-span-12 lg:col-span-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <x-brand-mark class="h-10" />
                    <span class="font-bold text-lg">NexaCore<span class="text-sky-400">Tech</span></span>
                </a>
                <p class="mt-4 text-slate-400 text-sm leading-relaxed max-w-sm">{{ $setting('about_short') ?: 'Empowering Kenyan businesses through cutting-edge technology solutions. Your trusted IT partner.' }}</p>
                @if($socials)
                <div class="flex gap-2 mt-6">
                    @foreach($socials as $name => [$url, $icon])
                    <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $name }}"
                       class="w-10 h-10 rounded-xl bg-white/5 ring-1 ring-white/10 hover:bg-primary hover:ring-primary flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="{{ $icon }}"/></svg>
                    </a>
                    @endforeach
                </div>
                @endif
            </div>

            <div class="md:col-span-4 lg:col-span-2">
                <h3 class="text-sm font-semibold text-white">Services</h3>
                <ul class="mt-4 space-y-3 text-sm text-slate-400">
                    @foreach(['Web Development', 'Mobile Apps', 'Custom Software', 'Web Hosting', 'IT Support', 'Cybersecurity'] as $service)
                        <li><a href="{{ route('services') }}" class="hover:text-white transition-colors">{{ $service }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="md:col-span-4 lg:col-span-2">
                <h3 class="text-sm font-semibold text-white">Company</h3>
                <ul class="mt-4 space-y-3 text-sm text-slate-400">
                    <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">About Us</a></li>
                    <li><a href="{{ route('portfolio') }}" class="hover:text-white transition-colors">Portfolio</a></li>
                    <li><a href="{{ route('blog') }}" class="hover:text-white transition-colors">Blog</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Contact</a></li>
                    <li><a href="{{ route('quote') }}" class="hover:text-white transition-colors">Get a Quote</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Client Portal</a></li>
                </ul>
            </div>

            <div class="col-span-2 md:col-span-4 lg:col-span-4">
                <h3 class="text-sm font-semibold text-white">Get in touch</h3>
                <ul class="mt-4 space-y-4 text-sm text-slate-400">
                    <li class="flex items-start gap-3">
                        <span class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center flex-shrink-0 text-sky-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </span>
                        <span class="pt-1.5">{{ $footerAddress }}</span>
                    </li>
                    @if($setting('contact_phone'))
                    <li class="flex items-start gap-3">
                        <span class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center flex-shrink-0 text-sky-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </span>
                        <a href="tel:{{ preg_replace('/\s+/', '', $setting('contact_phone')) }}" class="pt-1.5 hover:text-white">{{ $setting('contact_phone') }}</a>
                    </li>
                    @endif
                    @if($setting('contact_email'))
                    <li class="flex items-start gap-3">
                        <span class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center flex-shrink-0 text-sky-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </span>
                        <a href="mailto:{{ $setting('contact_email') }}" class="pt-1.5 hover:text-white break-all">{{ $setting('contact_email') }}</a>
                    </li>
                    @endif
                    @if($setting('business_hours'))
                    <li class="flex items-start gap-3">
                        <span class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center flex-shrink-0 text-sky-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <span class="pt-1.5">{!! nl2br(e($setting('business_hours'))) !!}</span>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>

    <div class="relative border-t border-white/10">
        <div class="container-site py-6 flex flex-col sm:flex-row justify-between items-center gap-2 text-sm text-slate-500">
            <p>&copy; {{ date('Y') }} NexaCore Technologies Ltd. All rights reserved.</p>
            <p>Proudly built in Kenya 🇰🇪</p>
        </div>
    </div>
</footer>

@include('partials.support-widget')

@include('partials.site-motion')
@stack('scripts')
</body>
</html>
