@extends('layouts.public')

@section('title', 'Home')
@section('description', 'NexaCore Technologies is a Nairobi-based IT company building websites, custom software and mobile apps, plus hosting, IT support and cybersecurity for businesses across Kenya and East Africa.')

@section('content')
@php
    // Settings may already carry a "+" (e.g. "150+"); never double it.
    $plus = fn ($v) => str_ends_with((string) $v, '+') ? $v : $v . '+';

    $homeServices = $services->take(6);
@endphp

{{-- ───────── Technology marquee ───────── --}}
@php
    $techLogos = require resource_path('data/tech-logos.php');
    $techColors = [
        'Laravel' => '#FF2D20', 'PHP' => '#777BB4', 'React' => '#149ECA', 'Vue.js' => '#42B883',
        'Flutter' => '#02569B', 'Android' => '#34A853', 'iOS' => '#111827', 'Node.js' => '#5FA04E',
        'Python' => '#3776AB', 'MySQL' => '#4479A1', 'PostgreSQL' => '#4169E1', 'Docker' => '#2496ED',
        'WordPress' => '#21759B', 'Figma' => '#F24E1E', 'Tailwind CSS' => '#06B6D4', 'Google Cloud' => '#4285F4',
        'Cloudflare' => '#F38020', 'DigitalOcean' => '#0080FF',
    ];
@endphp
<section class="nx-tech" aria-label="Technologies we build with">
    <div class="nx-tech-viewport">
        @foreach([false, true] as $copy)
        <ul class="nx-tech-track" @if($copy) aria-hidden="true" @endif>
            @foreach($techLogos as [$name, $path])
            <li class="nx-tech-item" style="--brand: {{ $techColors[$name] ?? '#1D4ED8' }}">
                <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor" aria-hidden="true"><path d="{{ $path }}"/></svg>
                <span>{{ $name }}</span>
            </li>
            @endforeach
        </ul>
        @endforeach
    </div>
</section>

{{-- ───────── Hero ───────── --}}
<section class="relative overflow-hidden bg-[#050d1a] text-white">
    <div class="absolute inset-0 bg-grid opacity-70 [mask-image:radial-gradient(ellipse_at_top,black_30%,transparent_75%)]"></div>
    <div class="absolute -top-40 -left-40 w-[36rem] h-[36rem] max-w-[120vw] rounded-full bg-blue-700/30 blur-[120px] pointer-events-none"></div>
    <div class="absolute -bottom-48 -right-32 w-[32rem] h-[32rem] max-w-[120vw] rounded-full bg-primary/25 blur-[120px] pointer-events-none"></div>
    <canvas class="nx-waves" data-nx-waves aria-hidden="true"></canvas>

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

            {{-- Visual (tablet + desktop): rotating featured projects --}}
            <div class="hidden md:block lg:col-span-5">
                <div class="relative max-w-md mx-auto">
                    <div class="absolute -inset-4 rounded-[2rem] bg-gradient-to-br from-primary/30 to-cyan-400/10 blur-2xl"></div>
                    @if($portfolio->isNotEmpty())
                    <div class="nx-pc relative" x-data="nxProjectCard({{ $portfolio->count() }})" @mouseenter="hover = true" @mouseleave="hover = false" :class="{ 'is-paused': hover }"
                         role="region" aria-roledescription="carousel" aria-label="Featured projects">
                        <div class="nx-pc-head">
                            <p class="nx-pc-eyebrow"><span class="nx-pc-live"></span>Featured project</p>
                            <p class="nx-pc-count"><span x-text="String(i + 1).padStart(2, '0')">01</span> / {{ str_pad($portfolio->count(), 2, '0', STR_PAD_LEFT) }}</p>
                        </div>
                        <div class="nx-pc-stage">
                            @foreach($portfolio as $item)
                            <article class="nx-pc-slide {{ $loop->first ? 'is-active' : '' }}" :class="{ 'is-active': i === {{ $loop->index }} }"
                                     aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $loop->count }}" :aria-hidden="i !== {{ $loop->index }}">
                                <a href="{{ route('portfolio.show', $item->id) }}" class="nx-pc-media" :tabindex="i === {{ $loop->index }} ? 0 : -1">
                                    <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" {{ $loop->first ? '' : 'loading=lazy' }}
                                         onerror="this.src='https://placehold.co/800x500/1D4ED8/white?text={{ urlencode($item->title) }}'">
                                    <span class="nx-pc-badge">{{ $item->category }}</span>
                                </a>
                                <div class="nx-pc-body">
                                    <h3 class="nx-pc-title">{{ $item->title }}</h3>
                                    @if($item->client_name)<p class="nx-pc-client">For {{ $item->client_name }}</p>@endif
                                    <p class="nx-pc-desc">{{ \Illuminate\Support\Str::limit($item->description, 110) }}</p>
                                    <a href="{{ route('portfolio.show', $item->id) }}" class="nx-pc-link" :tabindex="i === {{ $loop->index }} ? 0 : -1">
                                        View project
                                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                                    </a>
                                </div>
                                <span class="nx-pc-progress" @animationend="i === {{ $loop->index }} && next()"></span>
                            </article>
                            @endforeach
                        </div>
                        <div class="nx-pc-foot">
                            <div class="nx-pc-dots">
                                @foreach($portfolio as $item)
                                <button type="button" class="{{ $loop->first ? 'is-active' : '' }}" :class="{ 'is-active': i === {{ $loop->index }} }" @click="go({{ $loop->index }})" aria-label="Show project {{ $loop->iteration }}"></button>
                                @endforeach
                            </div>
                            <div class="nx-pc-arrows">
                                <button type="button" @click="prev()" aria-label="Previous project"><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg></button>
                                <button type="button" @click="next()" aria-label="Next project"><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg></button>
                            </div>
                        </div>
                        <div class="nx-pc-stat">
                            <span class="nx-pc-stat-icon"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"/></svg></span>
                            <div>
                                <p class="nx-pc-stat-title">{{ $plus($stats['projects']) }} projects shipped</p>
                                <p class="nx-pc-stat-sub">Across Kenya &amp; East Africa</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@include('partials.home-effects')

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
@php
    $tones = require resource_path('data/service-tones.php');
    $toneOf = fn ($i) => $tones[$i % count($tones)];
    $toneStyle = fn ($i) => '--tone:' . $toneOf($i)[0] . ';--tone-soft:' . $toneOf($i)[1] . ';--tone-deep:' . $toneOf($i)[2];
@endphp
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

        @if($homeServices->isNotEmpty())
        {{-- Large screens: hover list with a coloured preview tile --}}
        <div class="nx-sx" x-data="{ a: 0 }">
            <ul class="nx-sx-list" role="list">
                @foreach($homeServices as $service)
                <li style="{{ $toneStyle($loop->index) }}">
                    <a href="{{ route('services') }}#service-{{ $service->id }}" class="nx-sx-row"
                       :class="{ 'is-active': a === {{ $loop->index }} }"
                       @mouseenter="a = {{ $loop->index }}" @focus="a = {{ $loop->index }}">
                        <span class="nx-sx-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="nx-sx-ico"><x-service-icon :title="$service->title" class="w-5 h-5" /></span>
                        <span class="nx-sx-title">{{ $service->title }}</span>
                        <svg class="nx-sx-arrow" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                </li>
                @endforeach
            </ul>

            <div class="nx-sx-stage" aria-hidden="true">
                @foreach($homeServices as $service)
                <div class="nx-sx-panel" style="{{ $toneStyle($loop->index) }}" :class="{ 'is-active': a === {{ $loop->index }} }">
                    <span class="nx-sx-big"><x-service-icon :title="$service->title" class="w-9 h-9" /></span>
                    <span class="nx-sx-tag">Service {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="nx-sx-h">{{ $service->title }}</h3>
                    <p class="nx-sx-p">{{ \Illuminate\Support\Str::limit($service->description ?: $service->short_description, 230) }}</p>
                    @if(!empty($service->features))
                    <ul class="nx-sx-feats">
                        @foreach(array_slice($service->features, 0, 4) as $feature)
                        <li><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>{{ $feature }}</li>
                        @endforeach
                    </ul>
                    @endif
                    <span class="nx-sx-more">Explore this service
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </span>
                    <span class="nx-sx-orb"></span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Phones and tablets: coloured cards --}}
        <div class="nx-sc-grid">
            @foreach($homeServices as $service)
            <a href="{{ route('services') }}#service-{{ $service->id }}" class="nx-sc" style="{{ $toneStyle($loop->index) }}">
                <span class="nx-sc-top">
                    <span class="nx-sc-ico"><x-service-icon :title="$service->title" class="w-6 h-6" /></span>
                    <span class="nx-sc-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                </span>
                <h3 class="nx-sc-h">{{ $service->title }}</h3>
                <p class="nx-sc-p">{{ $service->short_description }}</p>
                <span class="nx-sc-more">Learn more
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </span>
            </a>
            @endforeach
        </div>
        @else
        <div class="empty-state card">
            <p class="text-muted">Our services will be listed here soon.</p>
        </div>
        @endif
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
