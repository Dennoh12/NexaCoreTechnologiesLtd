@extends('layouts.public')

@section('title', 'About Us — NexaCore Technologies Ltd')
@section('description', 'Learn about NexaCore Technologies Ltd — our story, mission, vision, team, and milestones as Kenya\'s trusted IT partner.')

@section('content')

{{-- Hero --}}
<section class="bg-gradient-to-r from-dark to-slate-800 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-primary font-semibold text-sm uppercase tracking-wider mb-2">About Us</p>
            <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4">Our Story</h1>
            <p class="text-xl text-white/70">Building Kenya's digital future, one solution at a time.</p>
        </div>
    </div>
</section>

{{-- Story & Mission --}}
<section class="py-20 bg-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <p class="text-primary font-semibold text-sm uppercase tracking-wider mb-2">Company Story</p>
                <h2 class="text-3xl font-bold text-dark mb-6">From a Vision to Kenya's Leading IT Firm</h2>
                <div class="space-y-4 text-muted leading-relaxed">
                    <p>NexaCore Technologies Ltd was founded with a simple but powerful vision: to make world-class technology accessible to Kenyan businesses of all sizes. We saw a gap — small and medium enterprises struggling to compete digitally while lacking access to quality, affordable IT solutions.</p>
                    <p>Starting as a small web development shop in Nairobi, we've grown into a full-service IT solutions company with expertise spanning web development, mobile applications, enterprise software, cybersecurity, cloud solutions, and IT infrastructure.</p>
                    <p>Today, we serve clients across Kenya and East Africa, helping businesses in retail, healthcare, education, logistics, finance, and hospitality leverage technology to achieve their goals.</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="card bg-primary text-white border-0">
                    <p class="text-4xl font-bold mb-1">150+</p>
                    <p class="text-white/80">Projects Delivered</p>
                </div>
                <div class="card">
                    <p class="text-4xl font-bold text-primary mb-1">80+</p>
                    <p class="text-muted">Happy Clients</p>
                </div>
                <div class="card">
                    <p class="text-4xl font-bold text-primary mb-1">5+</p>
                    <p class="text-muted">Years of Excellence</p>
                </div>
                <div class="card bg-dark text-white border-0">
                    <p class="text-4xl font-bold mb-1">30+</p>
                    <p class="text-white/80">Technologies</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Mission & Vision --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-8 mb-16">
            <div class="card border-l-4 border-primary">
                <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-dark mb-3">Our Mission</h3>
                <p class="text-muted leading-relaxed">To empower businesses with innovative, reliable, and affordable technology solutions that drive growth, efficiency, and competitive advantage in the digital economy.</p>
            </div>
            <div class="card border-l-4 border-accent">
                <div class="w-12 h-12 bg-accent/10 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-dark mb-3">Our Vision</h3>
                <p class="text-muted leading-relaxed">To be East Africa's most trusted technology partner, enabling every business — regardless of size — to harness the full power of digital transformation.</p>
            </div>
        </div>

        {{-- Values --}}
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-dark mb-2">Our Core Values</h2>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @php
            $values = [
                ['icon' => '🎯', 'title' => 'Excellence', 'desc' => 'We set high standards in everything we deliver.'],
                ['icon' => '🤝', 'title' => 'Integrity', 'desc' => 'Transparent, honest, and ethical in all dealings.'],
                ['icon' => '💡', 'title' => 'Innovation', 'desc' => 'Constantly exploring new technologies and approaches.'],
                ['icon' => '⚡', 'title' => 'Reliability', 'desc' => 'Dependable solutions and consistent performance.'],
            ];
            @endphp
            @foreach($values as $v)
            <div class="card text-center">
                <div class="text-4xl mb-3">{{ $v['icon'] }}</div>
                <h3 class="font-bold text-dark mb-2">{{ $v['title'] }}</h3>
                <p class="text-sm text-muted">{{ $v['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Team --}}
@if($team->count() > 0)
<section class="py-20 bg-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <p class="text-primary font-semibold text-sm uppercase tracking-wider mb-2">The People Behind NexaCore</p>
            <h2 class="section-title">Meet Our Team</h2>
            <p class="section-subtitle">Talented professionals dedicated to your success.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($team as $member)
            <div class="card text-center group">
                <img src="{{ $member->photo_url }}" alt="{{ $member->name }}"
                     class="w-24 h-24 rounded-full object-cover mx-auto mb-4 border-4 border-slate-100 group-hover:border-primary transition-colors">
                <h3 class="font-semibold text-dark">{{ $member->name }}</h3>
                <p class="text-sm text-primary font-medium">{{ $member->role }}</p>
                @if($member->bio)
                <p class="text-xs text-muted mt-2 line-clamp-2">{{ $member->bio }}</p>
                @endif
                @if($member->social_links)
                <div class="flex justify-center gap-2 mt-3">
                    @if(isset($member->social_links['linkedin']))
                    <a href="{{ $member->social_links['linkedin'] }}" target="_blank" class="w-7 h-7 bg-slate-100 hover:bg-primary hover:text-white rounded-full flex items-center justify-center text-xs transition-colors">in</a>
                    @endif
                    @if(isset($member->social_links['twitter']))
                    <a href="{{ $member->social_links['twitter'] }}" target="_blank" class="w-7 h-7 bg-slate-100 hover:bg-primary hover:text-white rounded-full flex items-center justify-center text-xs transition-colors">tw</a>
                    @endif
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Timeline --}}
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <p class="text-primary font-semibold text-sm uppercase tracking-wider mb-2">Our Journey</p>
            <h2 class="section-title">Company Milestones</h2>
        </div>
        <div class="relative">
            <div class="absolute left-8 top-0 bottom-0 w-0.5 bg-slate-200"></div>
            <div class="space-y-8">
                @php
                $milestones = [
                    ['year' => '2019', 'title' => 'Company Founded', 'desc' => 'NexaCore Technologies Ltd was established in Nairobi with a focus on web development for SMEs.'],
                    ['year' => '2020', 'title' => 'First 20 Clients', 'desc' => 'Grew to serve 20+ clients across Nairobi. Launched mobile app development division.'],
                    ['year' => '2021', 'title' => 'IT Support & Networking', 'desc' => 'Expanded into IT support and networking infrastructure. Opened first dedicated office.'],
                    ['year' => '2022', 'title' => 'Cloud & Cybersecurity', 'desc' => 'Launched cloud solutions and cybersecurity services. Team grew to 10 full-time professionals.'],
                    ['year' => '2023', 'title' => 'Regional Expansion', 'desc' => 'Extended operations to Uganda and Tanzania. Delivered 100th project milestone.'],
                    ['year' => '2024', 'title' => 'Enterprise Solutions', 'desc' => 'Launched enterprise software division. Partnered with global technology providers.'],
                    ['year' => '2025', 'title' => 'Growing Forward', 'desc' => 'Continuing to innovate and serve 80+ clients. Building the next generation of Kenyan tech.'],
                ];
                @endphp
                @foreach($milestones as $m)
                <div class="relative flex items-start gap-6">
                    <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center flex-shrink-0 z-10 border-4 border-background">
                        <span class="text-white font-bold text-xs text-center leading-tight">{{ $m['year'] }}</span>
                    </div>
                    <div class="card flex-1 mt-2">
                        <h3 class="font-semibold text-dark mb-1">{{ $m['title'] }}</h3>
                        <p class="text-sm text-muted">{{ $m['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-20 bg-primary">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-white mb-4">Ready to Work With Us?</h2>
        <p class="text-white/80 mb-8">Join 80+ businesses that trust NexaCore with their technology needs.</p>
        <a href="{{ route('quote') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-white text-primary font-bold rounded-lg hover:bg-slate-100 transition-colors text-lg">
            Get a Free Quote
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
    </div>
</section>

@endsection
