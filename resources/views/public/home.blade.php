@extends('layouts.public')

@section('title', 'Home')
@section('description', 'NexaCore Technologies is a Nairobi-based IT company building websites, custom software and mobile apps, plus hosting, IT support and cybersecurity for businesses across Kenya and East Africa.')

@section('content')
@php
    // Settings may already carry a "+" (e.g. "150+"); never double it.
    $plus = fn ($v) => str_ends_with((string) $v, '+') ? $v : $v . '+';

    $serviceIcons = [
        'Web Development'        => 'M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5',
        'Software Development'   => 'M6.75 7.5l3 2.25-3 2.25m4.5 0h3m-9 8.25h13.5A2.25 2.25 0 0021 18V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v12a2.25 2.25 0 002.25 2.25z',
        'Mobile App Development' => 'M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3',
        'Web Hosting'            => 'M5.25 14.25h13.5m-13.5 0a3 3 0 01-3-3m3 3a3 3 0 100 6h13.5a3 3 0 100-6m-16.5-3a3 3 0 013-3h13.5a3 3 0 013 3m-19.5 0a4.5 4.5 0 01.9-2.7L5.737 5.1a3.375 3.375 0 012.7-1.35h7.126c1.062 0 2.062.5 2.7 1.35l2.587 3.45a4.5 4.5 0 01.9 2.7m0 0a3 3 0 01-3 3m0 3h.008v.008h-.008v-.008zm0-6h.008v.008h-.008v-.008zm-3 6h.008v.008h-.008v-.008zm0-6h.008v.008h-.008v-.008z',
        'IT Support'             => 'M16.712 4.33a9.027 9.027 0 011.652 1.306c.51.51.944 1.064 1.306 1.652M16.712 4.33l-3.448 4.138m3.448-4.138a9.014 9.014 0 00-9.424 0M19.67 7.288l-4.138 3.448m4.138-3.448a9.014 9.014 0 010 9.424m-4.138-5.976a3.736 3.736 0 00-.88-1.388 3.737 3.737 0 00-1.388-.88m2.268 2.268a3.765 3.765 0 010 2.528m-2.268-4.796a3.765 3.765 0 00-2.528 0m4.796 4.796c-.181.506-.475.982-.88 1.388a3.736 3.736 0 01-1.388.88m2.268-2.268l4.138 3.448m0 0a9.027 9.027 0 01-1.306 1.652c-.51.51-1.064.944-1.652 1.306m0 0l-3.448-4.138m3.448 4.138a9.014 9.014 0 01-9.424 0m5.976-4.138a3.765 3.765 0 01-2.528 0m0 0a3.736 3.736 0 01-1.388-.88 3.737 3.737 0 01-.88-1.388m2.268 2.268L7.288 19.67m0 0a9.024 9.024 0 01-1.652-1.306 9.027 9.027 0 01-1.306-1.652m0 0l4.138-3.448M4.33 16.712a9.014 9.014 0 010-9.424m4.138 5.976a3.765 3.765 0 010-2.528m0 0c.181-.506.475-.982.88-1.388a3.736 3.736 0 011.388-.88m-2.268 2.268L4.33 7.288m6.406 1.18L7.288 4.33m0 0a9.024 9.024 0 00-1.652 1.306A9.025 9.025 0 004.33 7.288',
        'Networking'             => 'M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418',
        'UI/UX Design'           => 'M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42',
        'Cybersecurity'          => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z',
        'Database Management'    => 'M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125',
        'Cloud Solutions'        => 'M2.25 15a4.5 4.5 0 004.5 4.5H18a3.75 3.75 0 001.332-7.257 3 3 0 00-3.758-3.848 5.25 5.25 0 00-10.233 2.33A4.502 4.502 0 002.25 15z',
    ];
    $defaultIcon = 'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z';
    $homeServices = $services->take(6);
@endphp

{{-- ───────── Hero ───────── --}}
<section class="relative overflow-hidden bg-[#050d1a] text-white">
    <div class="absolute inset-0 bg-grid opacity-70 [mask-image:radial-gradient(ellipse_at_top,black_30%,transparent_75%)]"></div>
    <div class="absolute -top-40 -left-40 w-[36rem] h-[36rem] max-w-[120vw] rounded-full bg-blue-700/30 blur-[120px] pointer-events-none"></div>
    <div class="absolute -bottom-48 -right-32 w-[32rem] h-[32rem] max-w-[120vw] rounded-full bg-primary/25 blur-[120px] pointer-events-none"></div>

    <div class="relative container-site pt-14 pb-16 sm:pt-20 sm:pb-24 lg:pt-28 lg:pb-32">
        <div class="grid lg:grid-cols-12 gap-12 lg:gap-10 items-center">
            <div class="lg:col-span-7 text-center lg:text-left">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/5 ring-1 ring-white/10 px-3.5 py-1.5 text-xs sm:text-sm text-slate-300">
                    <span class="relative flex h-2 w-2"><span class="absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75 animate-ping"></span><span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span></span>
                    Now booking projects for {{ now()->month >= 10 ? now()->year + 1 : now()->year }}
                </span>

                <h1 class="mt-6 text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-extrabold leading-[1.05] tracking-tight">
                    Empowering businesses
                    <span class="block bg-gradient-to-r from-blue-400 via-sky-300 to-cyan-300 bg-clip-text text-transparent">through technology.</span>
                </h1>

                <p class="mt-6 text-base sm:text-lg lg:text-xl text-slate-400 leading-relaxed max-w-xl mx-auto lg:mx-0">
                    World-class websites, mobile apps, software and IT infrastructure, built for Kenyan businesses to grow and compete globally.
                </p>

                <div class="mt-9 flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
                    <a href="{{ route('quote') }}" class="btn-primary btn-lg shadow-lg shadow-primary/40">
                        Get a Free Quote
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                    <a href="{{ route('portfolio') }}" class="btn btn-lg text-white bg-white/5 ring-1 ring-inset ring-white/15 hover:bg-white/10">
                        See Our Work
                    </a>
                </div>

                <dl class="mt-12 grid grid-cols-3 gap-4 max-w-md mx-auto lg:mx-0 border-t border-white/10 pt-8">
                    @foreach([['projects', 'Projects delivered'], ['clients', 'Happy clients'], ['experience', 'Years experience']] as [$key, $label])
                    <div class="text-center lg:text-left">
                        <dt class="sr-only">{{ $label }}</dt>
                        <dd class="text-2xl sm:text-3xl font-bold text-white">{{ $plus($stats[$key]) }}</dd>
                        <dd class="mt-1 text-xs sm:text-sm text-slate-400">{{ $label }}</dd>
                    </div>
                    @endforeach
                </dl>
            </div>

            {{-- Visual (tablet + desktop) --}}
            <div class="hidden md:block lg:col-span-5">
                <div class="relative max-w-md mx-auto">
                    <div class="absolute -inset-4 rounded-[2rem] bg-gradient-to-br from-primary/30 to-cyan-400/10 blur-2xl"></div>
                    <div class="relative rounded-3xl bg-white/[0.06] ring-1 ring-white/10 backdrop-blur-xl p-6 shadow-2xl">
                        <div class="flex items-center justify-between">
                            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">What we build</p>
                            <span class="flex gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-red-400/70"></span><span class="w-2.5 h-2.5 rounded-full bg-amber-400/70"></span><span class="w-2.5 h-2.5 rounded-full bg-emerald-400/70"></span></span>
                        </div>
                        <div class="mt-5 grid grid-cols-2 gap-3">
                            @foreach([
                                ['Web Development', 'text-blue-300 bg-blue-500/15'],
                                ['Mobile App Development', 'text-violet-300 bg-violet-500/15'],
                                ['Cloud Solutions', 'text-cyan-300 bg-cyan-500/15'],
                                ['Cybersecurity', 'text-emerald-300 bg-emerald-500/15'],
                                ['UI/UX Design', 'text-pink-300 bg-pink-500/15'],
                                ['IT Support', 'text-orange-300 bg-orange-500/15'],
                            ] as [$label, $color])
                            <div class="flex items-center gap-3 rounded-xl bg-white/[0.03] ring-1 ring-white/5 p-3">
                                <span class="w-9 h-9 rounded-lg {{ $color }} flex items-center justify-center flex-shrink-0">
                                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $serviceIcons[$label] }}"/></svg>
                                </span>
                                <span class="text-sm font-medium text-slate-200 leading-tight">{{ str_replace(' Development', '', $label) }}</span>
                            </div>
                            @endforeach
                        </div>
                        <div class="mt-4 flex items-center gap-4 rounded-2xl bg-gradient-to-r from-emerald-500/15 to-transparent ring-1 ring-emerald-400/20 p-4">
                            <span class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"/></svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-white">{{ $plus($stats['projects']) }} projects shipped</p>
                                <p class="text-xs text-slate-400">Across Kenya &amp; East Africa</p>
                            </div>
                            <div class="ml-auto hidden sm:flex -space-x-2">
                                @foreach(['B', 'M', 'J', 'A'] as $initial)
                                <span class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 ring-2 ring-[#0b1526] flex items-center justify-center text-xs font-bold">{{ $initial }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ───────── Trust strip ───────── --}}
<section class="border-b border-slate-100 bg-white">
    <div class="container-site py-6 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
        @foreach([
            ['M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z', 'Certified experts'],
            ['M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z', 'On-time delivery'],
            ['M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z', '24/7 support'],
        ] as [$icon, $label])
        <div class="flex items-center justify-center gap-2.5 text-slate-600 font-medium">
            <svg class="w-5 h-5 text-primary flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
            {{ $label }}
        </div>
        @endforeach
    </div>
</section>

{{-- ───────── Featured work ───────── --}}
@if($portfolio->count() > 0)
<section class="section bg-background">
    <div class="container-site">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-12">
            <div class="max-w-2xl">
                <span class="eyebrow">Our work</span>
                <h2 class="section-title mt-3">Featured projects</h2>
                <p class="section-subtitle">A glimpse of what we've built for businesses like yours.</p>
            </div>
            <a href="{{ route('portfolio') }}" class="btn-secondary self-start md:self-auto">View portfolio</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($portfolio as $item)
            <a href="{{ route('portfolio.show', $item->id) }}" class="group card-flush hover-lift flex flex-col {{ $loop->last && $loop->count === 3 ? 'sm:col-span-2 lg:col-span-1' : '' }}">
                <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                    <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" loading="lazy"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                         onerror="this.src='https://placehold.co/800x500/1D4ED8/white?text={{ urlencode($item->title) }}'">
                </div>
                <div class="p-5 sm:p-6 flex-1 flex flex-col">
                    <span class="badge-blue self-start">{{ $item->category }}</span>
                    <h3 class="mt-3 text-lg font-semibold text-dark group-hover:text-primary transition-colors">{{ $item->title }}</h3>
                    <p class="mt-1.5 text-sm text-muted line-clamp-2">{{ $item->description }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ───────── Blog ───────── --}}
@if($blogPosts->count() > 0)
<section class="section bg-white">
    <div class="container-site">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-12">
            <div class="max-w-2xl">
                <span class="eyebrow">Latest insights</span>
                <h2 class="section-title mt-3">From our blog</h2>
                <p class="section-subtitle">Tech tips, industry news and company updates.</p>
            </div>
            <a href="{{ route('blog') }}" class="btn-secondary self-start md:self-auto">Read the blog</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($blogPosts as $post)
            <article class="group card-flush hover-lift flex flex-col relative {{ $loop->last && $loop->count === 3 ? 'sm:col-span-2 lg:col-span-1' : '' }}">
                <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                    <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" loading="lazy"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                         onerror="this.src='https://placehold.co/800x500/1D4ED8/white?text=Blog'">
                </div>
                <div class="p-5 sm:p-6 flex-1 flex flex-col">
                    <div class="flex items-center gap-3 text-xs text-muted">
                        @if($post->category)<span class="badge-blue">{{ $post->category->name }}</span>@endif
                        <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('M j, Y') }}</time>
                    </div>
                    <h3 class="mt-3 text-lg font-semibold text-dark leading-snug line-clamp-2 group-hover:text-primary transition-colors">
                        <a href="{{ route('blog.show', $post->slug) }}" class="after:absolute after:inset-0">{{ $post->title }}</a>
                    </h3>
                    <p class="mt-2 text-sm text-muted line-clamp-2 flex-1">{{ $post->excerpt }}</p>
                    <p class="mt-4 text-xs font-medium text-slate-500">By {{ $post->author->name }}</p>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ───────── Services ───────── --}}
<section class="section bg-background">
    <div class="container-site">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-12">
            <div class="max-w-2xl">
                <span class="eyebrow">What we do</span>
                <h2 class="section-title mt-3">Services built around your growth</h2>
                <p class="section-subtitle">End-to-end IT solutions, from your first website to enterprise-grade infrastructure.</p>
            </div>
            <a href="{{ route('services') }}" class="btn-secondary self-start md:self-auto">
                All services
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6">
            @forelse($homeServices as $service)
            <a href="{{ route('services') }}#service-{{ $service->id }}" class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 hover-lift hover:border-primary/30 flex flex-col">
                <span class="pointer-events-none absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-primary to-sky-500 opacity-0 transition-opacity duration-300 group-hover:opacity-100"></span>
                <div class="flex items-start justify-between">
                    <span class="w-14 h-14 rounded-2xl bg-gradient-to-br from-primary to-sky-500 text-white flex items-center justify-center shadow-lg shadow-primary/20 transition-transform duration-300 group-hover:scale-105">
                        <x-service-icon :title="$service->title" class="w-7 h-7" />
                    </span>
                    <span class="text-sm font-semibold text-slate-300">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                </div>
                <h3 class="mt-6 text-lg font-semibold text-dark">{{ $service->title }}</h3>
                <p class="mt-2 text-sm text-muted leading-relaxed flex-1">{{ $service->short_description }}</p>
                <span class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between text-sm font-semibold text-primary">
                    Learn more
                    <span class="w-9 h-9 rounded-full bg-primary/10 text-primary flex items-center justify-center transition-colors duration-300 group-hover:bg-primary group-hover:text-white">
                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </span>
                </span>
            </a>
            @empty
            <div class="sm:col-span-2 lg:col-span-3 empty-state card">
                <p class="text-muted">Our services will be listed here soon.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ───────── Why choose us ───────── --}}
<section class="section bg-white">
    <div class="container-site">
        <div class="grid lg:grid-cols-12 gap-12 lg:gap-16">
            {{-- Left: pitch + feature cards --}}
            <div class="lg:col-span-7">
                <span class="eyebrow">Why NexaCore</span>
                <h2 class="section-title mt-3">A technology partner, not just a vendor</h2>
                <p class="section-subtitle">We stay with you after launch, measuring results, improving and supporting your team as you grow.</p>

                <div class="mt-10 grid sm:grid-cols-2 gap-4 sm:gap-5">
                    @foreach([
                    ['M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z', 'Fast delivery', 'Agile sprints and weekly demos keep projects moving without cutting corners.'],
                    ['M16.712 4.33a9.027 9.027 0 011.652 1.306c.51.51.944 1.064 1.306 1.652M16.712 4.33l-3.448 4.138m3.448-4.138a9.014 9.014 0 00-9.424 0M19.67 7.288l-4.138 3.448m4.138-3.448a9.014 9.014 0 010 9.424m-4.138-5.976a3.736 3.736 0 00-.88-1.388 3.737 3.737 0 00-1.388-.88m2.268 2.268a3.765 3.765 0 010 2.528m-2.268-4.796a3.765 3.765 0 00-2.528 0m4.796 4.796c-.181.506-.475.982-.88 1.388a3.736 3.736 0 01-1.388.88m2.268-2.268l4.138 3.448m0 0a9.027 9.027 0 01-1.306 1.652c-.51.51-1.064.944-1.652 1.306m0 0l-3.448-4.138m3.448 4.138a9.014 9.014 0 01-9.424 0m5.976-4.138a3.765 3.765 0 01-2.528 0m0 0a3.736 3.736 0 01-1.388-.88 3.737 3.737 0 01-.88-1.388m2.268 2.268L7.288 19.67m0 0a9.024 9.024 0 01-1.652-1.306 9.027 9.027 0 01-1.306-1.652m0 0l4.138-3.448M4.33 16.712a9.014 9.014 0 010-9.424m4.138 5.976a3.765 3.765 0 010-2.528m0 0c.181-.506.475-.982.88-1.388a3.736 3.736 0 011.388-.88m-2.268 2.268L4.33 7.288m6.406 1.18L7.288 4.33m0 0a9.024 9.024 0 00-1.652 1.306A9.025 9.025 0 004.33 7.288', '24/7 support', 'A real team on call around the clock to keep your systems running.'],
                    ['M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'Transparent pricing', 'Enterprise-grade work at SME-friendly prices, with clear quotes and no surprises.'],
                    ['M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5', 'Expert team', 'Certified engineers across web, mobile, cloud and infrastructure.']
                    ] as $i => [$icon, $title, $desc])
                    <div class="group relative rounded-2xl border border-slate-200 bg-white p-6 hover-lift hover:border-primary/30">
                        <div class="flex items-start justify-between">
                            <span class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center transition duration-300 group-hover:bg-primary group-hover:text-white">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                            </span>
                            <span class="text-sm font-semibold text-slate-300">0{{ $i + 1 }}</span>
                        </div>
                        <h3 class="mt-5 text-lg font-semibold text-dark">{{ $title }}</h3>
                        <p class="mt-2 text-sm text-muted leading-relaxed">{{ $desc }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Right: results panel --}}
            <div class="lg:col-span-5">
                <div class="relative h-full overflow-hidden rounded-3xl bg-dark text-white p-8 sm:p-10 flex flex-col shadow-2xl">
                    <div class="pointer-events-none absolute -top-16 -right-16 w-64 h-64 rounded-full bg-primary/40 blur-3xl"></div>

                    <div class="relative">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-medium text-blue-100">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            Our track record
                        </span>
                        <h3 class="mt-5 text-2xl sm:text-3xl font-bold tracking-tight">Results that speak for themselves</h3>
                    </div>

                    <dl class="relative mt-8 grid grid-cols-2 gap-0.5 overflow-hidden rounded-2xl bg-white/15">
                        @foreach([
                            [$plus($stats['projects']), 'Projects completed'],
                            [$plus($stats['clients']), 'Happy clients'],
                            [$plus($stats['experience']), 'Years of experience'],
                            [$plus($stats['technologies']), 'Technologies mastered'],
                        ] as [$value, $label])
                        <div class="bg-dark p-5 sm:p-6">
                            <dd class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white">{{ $value }}</dd>
                            <dt class="mt-1 text-sm text-slate-400">{{ $label }}</dt>
                        </div>
                        @endforeach
                    </dl>

                    <div class="h-8 shrink-0"></div>
                    <div class="relative mt-auto pt-6 border-t border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <p class="text-sm text-slate-300">Ready to build something great?</p>
                        <a href="{{ route('quote') }}" class="btn-primary">
                            Get a free quote
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ───────── Testimonials ───────── --}}
<section class="section bg-background">
    <div class="container-site">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="eyebrow">Client stories</span>
            <h2 class="section-title mt-3">Trusted by growing businesses</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                ['Grace Wambui', 'CEO, ShopFast Kenya', 'NexaCore transformed our entire e-commerce operation. They built our platform from scratch in just 6 weeks, and sales grew by 180% in the first quarter.'],
                ['James Otieno', 'Director, SafariTours Ltd', 'Outstanding IT support and networking. They configured our office network and set up a secure remote-work environment seamlessly. A highly professional team.'],
                ['Amina Hassan', 'Founder, HealthTrack App', 'The mobile app they developed exceeded all expectations. Clean design, fast performance, and they were reachable throughout the whole process.'],
            ] as [$name, $role, $quote])
            <figure class="card flex flex-col">
                <div class="flex gap-0.5 text-amber-400">
                    @for($i = 0; $i < 5; $i++)
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <blockquote class="mt-4 text-slate-600 leading-relaxed flex-1">“{{ $quote }}”</blockquote>
                <figcaption class="mt-6 flex items-center gap-3 pt-5 border-t border-slate-100">
                    <span class="w-10 h-10 rounded-full bg-gradient-to-br from-primary to-sky-500 text-white flex items-center justify-center font-semibold">{{ substr($name, 0, 1) }}</span>
                    <span>
                        <span class="block font-semibold text-dark text-sm">{{ $name }}</span>
                        <span class="block text-xs text-muted">{{ $role }}</span>
                    </span>
                </figcaption>
            </figure>
            @endforeach
        </div>
    </div>
</section>


@endsection
