@extends('layouts.public')

@section('title', 'NexaCore Technologies Ltd — Empowering Businesses Through Technology')

@section('content')

{{-- Hero Section --}}
<section class="relative min-h-screen flex items-center overflow-hidden bg-[#050d1a]">

    {{-- Animated gradient orbs --}}
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-[-10%] left-[-5%] w-[600px] h-[600px] bg-blue-700/30 rounded-full blur-[120px] animate-pulse"></div>
        <div class="absolute bottom-[-10%] right-[-5%] w-[500px] h-[500px] bg-primary/25 rounded-full blur-[120px] animate-pulse" style="animation-delay:1.5s"></div>
        <div class="absolute top-[40%] left-[40%] w-[300px] h-[300px] bg-indigo-600/15 rounded-full blur-[80px]"></div>
    </div>

    {{-- Grid overlay --}}
    <div class="absolute inset-0 opacity-[0.04]"
         style="background-image:linear-gradient(#fff 1px,transparent 1px),linear-gradient(90deg,#fff 1px,transparent 1px);background-size:60px 60px"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-0 w-full">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-8 items-center min-h-screen lg:min-h-[calc(100vh-80px)]">

            {{-- Left: Copy --}}
            <div class="pt-8 lg:pt-0">
                <div class="inline-flex items-center gap-2 bg-white/8 border border-white/15 rounded-full px-4 py-2 mb-7">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-400"></span>
                    </span>
                    <span class="text-white/75 text-sm font-medium tracking-wide">Kenya's Premier IT Solutions Company</span>
                </div>

                <h1 class="text-5xl sm:text-6xl lg:text-[4.25rem] xl:text-[5rem] font-extrabold text-white leading-[1.08] tracking-tight mb-6">
                    Empowering<br>
                    Businesses<br>
                    <span class="bg-gradient-to-r from-blue-400 to-cyan-300 bg-clip-text text-transparent">
                        Through Tech
                    </span>
                </h1>

                <p class="text-lg sm:text-xl text-white/60 mb-10 leading-relaxed max-w-lg">
                    World-class websites, mobile apps, software, and IT infrastructure — built for Kenyan businesses to grow and compete globally.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 mb-14">
                    <a href="{{ route('quote') }}"
                       class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-primary hover:bg-blue-600 text-white font-bold rounded-xl text-base transition-all duration-200 shadow-lg shadow-primary/40 hover:shadow-primary/60 hover:-translate-y-0.5">
                        Get a Free Quote
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="{{ route('services') }}"
                       class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-white/8 border border-white/20 text-white font-semibold rounded-xl text-base hover:bg-white/15 transition-all duration-200 hover:-translate-y-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        View Services
                    </a>
                </div>

                {{-- Trust badges --}}
                <div class="flex flex-wrap items-center gap-6">
                    @php
                    $badges = [
                        ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'label' => 'Certified Experts'],
                        ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'On-Time Delivery'],
                        ['icon' => 'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z', 'label' => '24/7 Support'],
                    ];
                    @endphp
                    @foreach($badges as $badge)
                    <div class="flex items-center gap-2 text-white/50 text-sm">
                        <svg class="w-4 h-4 text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $badge['icon'] }}"/></svg>
                        {{ $badge['label'] }}
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Right: Floating stats / feature cards --}}
            <div class="hidden lg:flex flex-col gap-5 items-end">

                {{-- Stats row --}}
                <div class="flex gap-4 w-full justify-end">
                    @php
                    $heroStats = [
                        ['value' => $stats['projects'] . '+', 'label' => 'Projects Delivered', 'color' => 'from-blue-600 to-blue-500'],
                        ['value' => $stats['clients'] . '+', 'label' => 'Happy Clients', 'color' => 'from-indigo-600 to-indigo-500'],
                    ];
                    @endphp
                    @foreach($heroStats as $s)
                    <div class="bg-white/8 border border-white/12 backdrop-blur-sm rounded-2xl p-5 flex-1 max-w-[180px]">
                        <p class="text-3xl font-extrabold bg-gradient-to-br {{ $s['color'] }} bg-clip-text text-transparent">{{ $s['value'] }}</p>
                        <p class="text-white/55 text-sm mt-1">{{ $s['label'] }}</p>
                    </div>
                    @endforeach
                    <div class="bg-white/8 border border-white/12 backdrop-blur-sm rounded-2xl p-5 flex-1 max-w-[180px]">
                        <p class="text-3xl font-extrabold bg-gradient-to-br from-cyan-500 to-cyan-400 bg-clip-text text-transparent">{{ $stats['experience'] }}+</p>
                        <p class="text-white/55 text-sm mt-1">Years Experience</p>
                    </div>
                </div>

                {{-- Services preview card --}}
                <div class="bg-white/8 border border-white/12 backdrop-blur-sm rounded-2xl p-6 w-full max-w-[420px]">
                    <p class="text-white/40 text-xs uppercase tracking-widest font-semibold mb-4">What We Build</p>
                    <div class="grid grid-cols-2 gap-3">
                        @php
                        $heroServices = [
                            ['icon' => 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4', 'label' => 'Web Development', 'color' => 'bg-blue-500/15 text-blue-400'],
                            ['icon' => 'M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z', 'label' => 'Mobile Apps', 'color' => 'bg-purple-500/15 text-purple-400'],
                            ['icon' => 'M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z', 'label' => 'Cloud Solutions', 'color' => 'bg-cyan-500/15 text-cyan-400'],
                            ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'label' => 'Cybersecurity', 'color' => 'bg-green-500/15 text-green-400'],
                            ['icon' => 'M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z', 'label' => 'UI/UX Design', 'color' => 'bg-pink-500/15 text-pink-400'],
                            ['icon' => 'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z', 'label' => 'IT Support', 'color' => 'bg-orange-500/15 text-orange-400'],
                        ];
                        @endphp
                        @foreach($heroServices as $hs)
                        <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/5 transition-colors cursor-default">
                            <span class="w-9 h-9 {{ $hs['color'] }} rounded-lg flex items-center justify-center flex-shrink-0">
                                <svg class="w-4.5 h-4.5 w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $hs['icon'] }}"/></svg>
                            </span>
                            <span class="text-white/70 text-sm font-medium">{{ $hs['label'] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Live project activity card --}}
                <div class="bg-white/8 border border-white/12 backdrop-blur-sm rounded-2xl p-5 w-full max-w-[420px] flex items-center gap-4">
                    <div class="w-11 h-11 bg-green-500/20 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-white/80 text-sm font-semibold">{{ $stats['projects'] }} Projects Completed</p>
                        <p class="text-white/40 text-xs mt-0.5">Across Kenya & East Africa</p>
                    </div>
                    <div class="flex -space-x-2">
                        @foreach(['B','M','J','A'] as $initial)
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 border-2 border-[#050d1a] flex items-center justify-center text-white text-xs font-bold">{{ $initial }}</div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 hidden lg:flex flex-col items-center gap-2 text-white/30">
        <span class="text-xs tracking-widest uppercase">Scroll</span>
        <div class="w-5 h-9 rounded-full border border-white/20 flex items-start justify-center pt-1.5">
            <div class="w-1 h-2 bg-white/40 rounded-full animate-bounce"></div>
        </div>
    </div>
</section>

{{-- Services Overview --}}
<section class="py-20 bg-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <p class="text-primary font-semibold text-sm uppercase tracking-wider mb-2">What We Do</p>
            <h2 class="section-title">Our Services</h2>
            <p class="section-subtitle max-w-2xl mx-auto">Comprehensive IT solutions designed to accelerate your business growth.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @php
            $serviceIcons = [
                'Web Development'          => 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4',
                'Software Development'     => 'M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v10M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z',
                'Mobile App Development'   => 'M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z',
                'Web Hosting'              => 'M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01',
                'IT Support'               => 'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z',
                'Networking'               => 'M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
                'UI/UX Design'             => 'M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z',
                'Cybersecurity'            => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                'Database Management'      => 'M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4',
                'Cloud Solutions'          => 'M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z',
            ];
            @endphp
            @forelse($services as $service)
            <div class="card hover:border-primary hover:border transition-all group">
                <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center mb-4 group-hover:bg-primary transition-colors">
                    <svg class="w-6 h-6 text-primary group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $serviceIcons[$service->title] ?? 'M13 10V3L4 14h7v7l9-11h-7z' }}"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-dark mb-2">{{ $service->title }}</h3>
                <p class="text-sm text-muted leading-relaxed">{{ $service->short_description }}</p>
                <a href="{{ route('services') }}" class="inline-flex items-center gap-1 text-primary text-sm font-medium mt-3 hover:gap-2 transition-all">
                    Learn more <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
            @empty
            <div class="col-span-4 text-center text-muted py-10">Services loading soon...</div>
            @endforelse
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('services') }}" class="btn-secondary">View All Services</a>
        </div>
    </div>
</section>

{{-- Why Choose Us --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <p class="text-primary font-semibold text-sm uppercase tracking-wider mb-2">Why Us</p>
                <h2 class="section-title mb-4">Why Choose NexaCore?</h2>
                <p class="text-muted leading-relaxed mb-8">We're more than just an IT company — we're your technology partner committed to delivering results that matter to your business.</p>
                <div class="space-y-6">
                    @php
                    $reasons = [
                        ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Fast Delivery', 'desc' => 'We deliver projects on time, every time. Our agile process ensures quick turnarounds without compromising quality.', 'color' => 'bg-blue-50 text-blue-600'],
                        ['icon' => 'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z', 'title' => '24/7 Support', 'desc' => 'Our support team is available around the clock to address any issues and keep your systems running smoothly.', 'color' => 'bg-green-50 text-green-600'],
                        ['icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Affordable Pricing', 'desc' => 'Enterprise-level solutions at SME-friendly prices. Transparent quotes with no hidden charges.', 'color' => 'bg-yellow-50 text-yellow-600'],
                        ['icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z', 'title' => 'Expert Team', 'desc' => 'Our certified professionals bring years of industry experience across web, mobile, software, and infrastructure.', 'color' => 'bg-purple-50 text-purple-600'],
                    ];
                    @endphp
                    @foreach($reasons as $r)
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 {{ $r['color'] }} rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $r['icon'] }}"/></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-dark mb-1">{{ $r['title'] }}</h3>
                            <p class="text-sm text-muted">{{ $r['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                @php
                $statsDisplay = [
                    ['value' => $stats['projects'], 'label' => 'Projects Completed', 'color' => 'bg-primary'],
                    ['value' => $stats['clients'], 'label' => 'Happy Clients', 'color' => 'bg-accent'],
                    ['value' => $stats['experience'] . ' Yrs', 'label' => 'Years of Experience', 'color' => 'bg-slate-700'],
                    ['value' => $stats['technologies'], 'label' => 'Technologies Used', 'color' => 'bg-green-600'],
                ];
                @endphp
                @foreach($statsDisplay as $stat)
                <div class="{{ $stat['color'] }} text-white rounded-2xl p-6 flex flex-col justify-between min-h-[140px]">
                    <p class="text-4xl font-bold">{{ $stat['value'] }}</p>
                    <p class="text-white/80 font-medium">{{ $stat['label'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Featured Portfolio --}}
@if($portfolio->count() > 0)
<section class="py-20 bg-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <p class="text-primary font-semibold text-sm uppercase tracking-wider mb-2">Our Work</p>
            <h2 class="section-title">Featured Projects</h2>
            <p class="section-subtitle">A glimpse of what we've built for our clients.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($portfolio as $item)
            <div class="bg-white rounded-xl overflow-hidden border border-slate-100 hover:border-primary transition-all group">
                <div class="aspect-video bg-slate-100 overflow-hidden">
                    <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                         onerror="this.src='https://placehold.co/600x400/1D4ED8/white?text={{ urlencode($item->title) }}'">
                </div>
                <div class="p-5">
                    <span class="text-xs font-semibold text-primary bg-primary/10 px-2 py-1 rounded-full">{{ $item->category }}</span>
                    <h3 class="font-semibold text-dark mt-3 mb-1">{{ $item->title }}</h3>
                    <p class="text-sm text-muted line-clamp-2">{{ $item->description }}</p>
                    <a href="{{ route('portfolio.show', $item->id) }}" class="inline-flex items-center gap-1 text-primary text-sm font-medium mt-3 hover:gap-2 transition-all">
                        View Details <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('portfolio') }}" class="btn-secondary">View All Projects</a>
        </div>
    </div>
</section>
@endif

{{-- Testimonials --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <p class="text-primary font-semibold text-sm uppercase tracking-wider mb-2">Client Stories</p>
            <h2 class="section-title">What Our Clients Say</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php
            $testimonials = [
                ['name' => 'Grace Wambui', 'role' => 'CEO, ShopFast Kenya', 'quote' => 'NexaCore transformed our entire e-commerce operation. Their team built our platform from scratch in just 6 weeks, and sales grew by 180% in the first quarter.', 'rating' => 5],
                ['name' => 'James Otieno', 'role' => 'Director, SafariTours Ltd', 'quote' => 'Outstanding IT support and networking setup. They configured our office network and set up a secure remote work environment seamlessly. Highly professional team.', 'rating' => 5],
                ['name' => 'Amina Hassan', 'role' => 'Founder, HealthTrack App', 'quote' => 'The mobile app they developed for us exceeded all expectations. Clean design, fast performance, and they were available 24/7 throughout the entire development process.', 'rating' => 5],
            ];
            @endphp
            @foreach($testimonials as $t)
            <div class="card relative">
                <div class="flex mb-3">
                    @for($i = 0; $i < $t['rating']; $i++)
                    <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <p class="text-muted text-sm leading-relaxed mb-4">"{{ $t['quote'] }}"</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center font-semibold text-primary">
                        {{ substr($t['name'], 0, 1) }}
                    </div>
                    <div>
                        <p class="font-semibold text-dark text-sm">{{ $t['name'] }}</p>
                        <p class="text-xs text-muted">{{ $t['role'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Blog Preview --}}
@if($blogPosts->count() > 0)
<section class="py-20 bg-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <p class="text-primary font-semibold text-sm uppercase tracking-wider mb-2">Latest Insights</p>
            <h2 class="section-title">From Our Blog</h2>
            <p class="section-subtitle">Tech tips, industry news, and company updates.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($blogPosts as $post)
            <article class="bg-white rounded-xl overflow-hidden border border-slate-100 hover:border-primary transition-all group">
                <div class="aspect-video bg-slate-100 overflow-hidden">
                    <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                         onerror="this.src='https://placehold.co/600x400/1D4ED8/white?text=Blog'">
                </div>
                <div class="p-5">
                    @if($post->category)
                    <span class="text-xs font-semibold text-primary bg-primary/10 px-2 py-1 rounded-full">{{ $post->category->name }}</span>
                    @endif
                    <h3 class="font-semibold text-dark mt-3 mb-2 line-clamp-2 group-hover:text-primary transition-colors">
                        <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                    </h3>
                    <p class="text-sm text-muted line-clamp-2 mb-3">{{ $post->excerpt }}</p>
                    <div class="flex items-center justify-between text-xs text-muted">
                        <span>{{ $post->author->name }}</span>
                        <span>{{ $post->published_at?->format('d/m/Y') }}</span>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('blog') }}" class="btn-secondary">Read More Articles</a>
        </div>
    </div>
</section>
@endif

{{-- CTA Banner --}}
<section class="py-20 bg-primary">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Ready to Start Your Project?</h2>
        <p class="text-xl text-white/80 mb-8">Let's turn your ideas into reality. Get a free consultation today.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('quote') }}" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-white text-primary font-bold rounded-lg hover:bg-slate-100 transition-colors text-lg">
                Get Started Today
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-white/10 border border-white/20 text-white font-semibold rounded-lg hover:bg-white/20 transition-colors text-lg">
                Contact Us
            </a>
        </div>
    </div>
</section>

@endsection
