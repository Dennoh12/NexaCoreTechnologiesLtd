@extends('layouts.public')

@section('title', 'About Us')
@section('description', 'Learn about NexaCore Technologies Ltd: our story, mission, vision, team, and milestones as Kenya\'s trusted IT partner.')

@section('content')
@php
    $plus = fn ($v) => str_ends_with((string) $v, '+') ? $v : $v . '+';
    $s = fn ($key, $default) => $plus(\App\Models\Setting::get($key, $default));
@endphp

@include('partials.page-hero', [
    'eyebrow' => 'About us',
    'title' => "Building Kenya's digital future, one solution at a time",
    'subtitle' => 'We help ambitious businesses across East Africa use technology to work smarter, serve customers better and grow faster.',
    'crumbs' => ['About' => null],
])

{{-- Story --}}
<section class="section bg-white">
    <div class="container-site grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
        <div>
            <span class="eyebrow">Our story</span>
            <h2 class="section-title mt-3">From a small web shop to a full-service IT partner</h2>
            <div class="mt-6 space-y-4 text-slate-600 leading-relaxed">
                <p>NexaCore Technologies Ltd was founded with a simple but powerful vision: to make world-class technology accessible to Kenyan businesses of all sizes. We saw small and medium enterprises struggling to compete digitally without access to quality, affordable IT solutions.</p>
                <p>Starting as a small web development shop in Nairobi, we've grown into a full-service company with expertise spanning web and mobile development, enterprise software, cybersecurity, cloud and IT infrastructure.</p>
                <p>Today we serve clients across Kenya and East Africa in retail, healthcare, education, logistics, finance and hospitality.</p>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4 sm:gap-5">
            @foreach([
                [$s('stat_projects', '150+'), 'Projects delivered', 'bg-gradient-to-br from-primary to-blue-500 text-white', 'text-white/80'],
                [$s('stat_clients', '80+'), 'Happy clients', 'bg-white ring-1 ring-slate-200', 'text-muted'],
                [$s('stat_experience', '5+'), 'Years of excellence', 'bg-white ring-1 ring-slate-200', 'text-muted'],
                [$s('stat_technologies', '30+'), 'Technologies', 'bg-dark text-white', 'text-white/70'],
            ] as [$value, $label, $bg, $labelColor])
            <div class="rounded-3xl {{ $bg }} p-6 sm:p-8 shadow-sm">
                <p class="text-4xl sm:text-5xl font-extrabold tracking-tight {{ str_contains($bg, 'text-white') ? '' : 'text-primary' }}">{{ $value }}</p>
                <p class="mt-2 text-sm sm:text-base font-medium {{ $labelColor }}">{{ $label }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Mission, vision & values --}}
<section class="section bg-background">
    <div class="container-site">
        <div class="grid md:grid-cols-2 gap-6">
            @foreach([
                ['Our mission', 'To empower businesses with innovative, reliable and affordable technology solutions that drive growth, efficiency and competitive advantage in the digital economy.', 'M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.448 14.9 14.9 0 01.06-.312m-2.24 2.39a4.493 4.493 0 00-1.757 4.306 4.493 4.493 0 004.306-1.758M16.5 9a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z'],
                ['Our vision', "To be East Africa's most trusted technology partner, enabling every business, regardless of size, to harness the full power of digital transformation.", 'M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
            ] as [$title, $text, $icon])
            <div class="card lg:p-10 relative overflow-hidden">
                <div class="absolute -top-16 -right-16 w-48 h-48 rounded-full bg-primary/5"></div>
                <span class="relative w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                </span>
                <h3 class="relative mt-5 text-xl font-bold text-dark">{{ $title }}</h3>
                <p class="relative mt-3 text-slate-600 leading-relaxed">{{ $text }}</p>
            </div>
            @endforeach
        </div>

        <div class="text-center max-w-2xl mx-auto mt-20 mb-10">
            <span class="eyebrow">What drives us</span>
            <h2 class="section-title mt-3">Our core values</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach([
                ['Excellence', 'We set high standards in everything we deliver.', 'M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z', 'bg-amber-50 text-amber-600'],
                ['Integrity', 'Transparent, honest and ethical in all our dealings.', 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z', 'bg-emerald-50 text-emerald-600'],
                ['Innovation', 'Constantly exploring new technologies and better ways.', 'M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18', 'bg-violet-50 text-violet-600'],
                ['Reliability', 'Dependable solutions and consistent performance.', 'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z', 'bg-blue-50 text-blue-600'],
            ] as [$title, $desc, $icon, $color])
            <div class="card hover-lift">
                <span class="w-11 h-11 rounded-xl {{ $color }} flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                </span>
                <h3 class="mt-4 font-semibold text-dark">{{ $title }}</h3>
                <p class="mt-1.5 text-sm text-muted leading-relaxed">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Team --}}
@if($team->count() > 0)
<section id="team" class="section bg-white scroll-mt-24">
    <div class="container-site">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="eyebrow">The people behind NexaCore</span>
            <h2 class="section-title mt-3">Meet our team</h2>
            <p class="section-subtitle">Talented professionals dedicated to your success.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($team as $member)
            <div class="group card text-center hover-lift">
                <a href="{{ route('team.show', $member) }}" class="block relative w-28 h-28 mx-auto" aria-label="View {{ $member->name }}'s profile">
                    <div class="absolute inset-0 rounded-full bg-gradient-to-br from-primary to-sky-400 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" loading="lazy"
                         class="relative w-28 h-28 rounded-full object-cover p-1 bg-white ring-1 ring-slate-200 group-hover:ring-0 transition">
                </a>
                <h3 class="mt-5 font-semibold text-dark"><a href="{{ route('team.show', $member) }}" class="hover:text-primary transition-colors">{{ $member->name }}</a></h3>
                <p class="text-sm text-primary font-medium">{{ $member->role }}</p>
                @if($member->bio)
                <p class="mt-3 text-sm text-muted line-clamp-3">{{ $member->bio }}</p>
                @endif
                <a href="{{ route('team.show', $member) }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:underline">
                    View full profile
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                @if(!empty($member->social_links['linkedin']) || !empty($member->social_links['twitter']))
                <div class="flex justify-center gap-2 mt-4">
                    @if(!empty($member->social_links['linkedin']))
                    <a href="{{ $member->social_links['linkedin'] }}" target="_blank" rel="noopener" aria-label="{{ $member->name }} on LinkedIn" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-primary hover:text-white flex items-center justify-center transition-colors">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452z"/></svg>
                    </a>
                    @endif
                    @if(!empty($member->social_links['twitter']))
                    <a href="{{ $member->social_links['twitter'] }}" target="_blank" rel="noopener" aria-label="{{ $member->name }} on X" class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-primary hover:text-white flex items-center justify-center transition-colors">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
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
<section class="section {{ $team->count() > 0 ? 'bg-background' : 'bg-white' }}">
    <div class="container-site">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="eyebrow">Our journey</span>
            <h2 class="section-title mt-3">Company milestones</h2>
        </div>
        <div class="relative max-w-4xl mx-auto">
            <div class="absolute left-5 md:left-1/2 top-2 bottom-2 w-px bg-gradient-to-b from-primary/40 via-slate-200 to-transparent md:-translate-x-px" aria-hidden="true"></div>
            <ol>
            @foreach([
                ['2019', 'Company founded', 'NexaCore Technologies Ltd was established in Nairobi with a focus on web development for SMEs.'],
                ['2020', 'First 20 clients', 'Grew to serve 20+ clients across Nairobi and launched our mobile app development division.'],
                ['2021', 'IT support & networking', 'Expanded into IT support and networking infrastructure, and opened our first dedicated office.'],
                ['2022', 'Cloud & cybersecurity', 'Launched cloud and cybersecurity services. The team grew to 10 full-time professionals.'],
                ['2023', 'Regional expansion', 'Extended operations to Uganda and Tanzania and delivered our 100th project.'],
                ['2024', 'Enterprise solutions', 'Launched our enterprise software division and partnered with global technology providers.'],
                ['2025', 'Growing forward', 'Serving 80+ clients and building the next generation of Kenyan tech.'],
            ] as [$year, $title, $desc])
            <li class="relative pl-14 md:pl-0 pb-8 last:pb-0 md:grid md:grid-cols-2 md:gap-12">
                <span class="absolute left-5 md:left-1/2 top-1.5 -translate-x-1/2 w-3.5 h-3.5 rounded-full bg-primary ring-4 ring-primary/15"></span>
                <div class="{{ $loop->even ? 'md:col-start-2' : 'md:text-right' }}">
                    <span class="inline-block text-xs font-bold text-primary bg-primary/10 rounded-full px-2.5 py-1">{{ $year }}</span>
                    <h3 class="mt-2 font-semibold text-dark">{{ $title }}</h3>
                    <p class="mt-1 text-sm text-muted leading-relaxed">{{ $desc }}</p>
                </div>
            </li>
            @endforeach
            </ol>
        </div>
    </div>
</section>

@endsection
