@extends('layouts.public')

@php
    $links      = array_filter((array) $member->social_links);
    $skills     = array_values(array_filter((array) $member->skills));
    $experience = array_values((array) $member->experience);
    $education  = array_values((array) $member->education);
    $certs      = array_values((array) $member->certifications);
    $summary    = $member->bio ?: \Illuminate\Support\Str::limit(strip_tags((string) $member->about), 155);
    $paragraphs = collect(preg_split("/\R\s*\R/", trim((string) ($member->about ?: $member->bio))))->filter();
@endphp

@section('title', $member->name . ' | ' . $member->role)
@section('description', \Illuminate\Support\Str::limit($summary ?: $member->name . ', ' . $member->role . ' at NexaCore Technologies Ltd.', 155))
@if($member->photo)
@section('og_image', $member->photo_url)
@endif

@push('schema')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        array_filter([
            '@type' => 'Person',
            'name' => $member->name,
            'jobTitle' => $member->role,
            'url' => route('team.show', $member),
            'image' => $member->photo ? $member->photo_url : null,
            'description' => $summary ?: null,
            'address' => $member->location ?: null,
            'knowsAbout' => $skills ?: null,
            'worksFor' => ['@id' => url('/') . '#organization'],
            'sameAs' => array_values($links) ?: null,
        ]),
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'About', 'item' => route('about')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $member->name, 'item' => route('team.show', $member)],
            ],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')

{{-- Profile header --}}
<section class="page-hero">
    <div class="absolute inset-0 bg-grid opacity-70 [mask-image:radial-gradient(ellipse_at_top_left,black_20%,transparent_70%)]"></div>
    <div class="absolute -top-32 -right-24 w-[28rem] h-[28rem] max-w-full rounded-full bg-primary/30 blur-[110px] pointer-events-none"></div>
    <div class="relative container-site pt-10 sm:pt-14 pb-16">
        <nav aria-label="Breadcrumb" class="mb-8">
            <ol class="flex flex-wrap items-center gap-1.5 text-sm text-slate-400">
                <li><a href="{{ route('home') }}" class="hover:text-white">Home</a></li>
                <li class="flex items-center gap-1.5"><span class="text-slate-600">/</span><a href="{{ route('about') }}#team" class="hover:text-white">Team</a></li>
                <li class="flex items-center gap-1.5 min-w-0"><span class="text-slate-600">/</span><span class="text-slate-300 truncate max-w-[12rem] sm:max-w-md">{{ $member->name }}</span></li>
            </ol>
        </nav>

        <div class="flex flex-col sm:flex-row sm:items-center gap-6">
            <div style="width:9.5rem;height:9.5rem" class="shrink-0 rounded-full p-1 bg-gradient-to-br from-primary to-sky-400 shadow-2xl shadow-slate-900/20">
                <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="w-full h-full rounded-full object-cover bg-white">
            </div>
            <div class="min-w-0">
                <span class="badge bg-primary/20 text-sky-300 ring-primary/40">{{ $member->role }}</span>
                <h1 class="mt-3">{{ $member->name }}</h1>
                @if($member->location)
                <div class="mt-3 flex items-center gap-1.5 text-sm text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    {{ $member->location }}
                </div>
                @endif
                <div class="mt-6 flex flex-wrap items-center gap-3">
                    @if($member->cv_url)
                    <a href="{{ $member->cv_url }}" target="_blank" rel="noopener" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Download CV
                    </a>
                    @endif
                    <a href="{{ route('contact') }}" class="btn text-white bg-white/5 ring-1 ring-inset ring-white/15 hover:bg-white/10">Work with {{ $member->first_name }}</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-background">
    <div class="container-site grid lg:grid-cols-3 gap-8 lg:gap-10">

        <div class="lg:col-span-2 space-y-8">
            {{-- About --}}
            @if($paragraphs->isNotEmpty())
            <div class="card lg:p-8">
                <h2 class="text-xl font-bold text-dark">About {{ $member->first_name }}</h2>
                <div class="mt-4 space-y-4 text-slate-600 leading-relaxed">
                    @foreach($paragraphs as $p)
                    <p class="whitespace-pre-line">{{ trim($p) }}</p>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Experience --}}
            @if(count($experience))
            <div class="card lg:p-8">
                <h2 class="text-xl font-bold text-dark">Work experience</h2>
                <div class="mt-6 relative">
                    <div style="left:7px" class="absolute top-2 bottom-2 w-px bg-gradient-to-b from-primary/40 via-slate-200 to-transparent" aria-hidden="true"></div>
                    <ol class="relative">
                    @foreach($experience as $job)
                    <li class="relative pl-6 pb-8 last:pb-0">
                        <span class="absolute left-0 top-1.5 w-3.5 h-3.5 rounded-full bg-primary ring-4 ring-primary/15"></span>
                        @if(!empty($job['period']))
                        <span class="inline-block text-xs font-bold text-primary bg-primary/10 rounded-full px-2.5 py-1">{{ $job['period'] }}</span>
                        @endif
                        <h3 class="mt-2 font-semibold text-dark">{{ $job['title'] ?: $job['company'] }}</h3>
                        @if(!empty($job['title']) && !empty($job['company']))
                        <p class="text-sm text-primary font-medium">{{ $job['company'] }}</p>
                        @endif
                        @if(!empty($job['description']))
                        <p class="mt-2 text-sm text-muted leading-relaxed whitespace-pre-line">{{ $job['description'] }}</p>
                        @endif
                    </li>
                    @endforeach
                    </ol>
                </div>
            </div>
            @endif

            {{-- Education --}}
            @if(count($education))
            <div class="card lg:p-8">
                <h2 class="text-xl font-bold text-dark">Education</h2>
                <ul class="mt-6 space-y-5">
                    @foreach($education as $edu)
                    <li class="flex gap-4">
                        <span class="shrink-0 w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422A12.083 12.083 0 0118 17.5c0 1.5-2.686 3.5-6 3.5s-6-2-6-3.5c0-2.4.1-4.6-.16-6.922L12 14z"/></svg>
                        </span>
                        <div class="min-w-0">
                            <h3 class="font-semibold text-dark">{{ $edu['qualification'] ?: $edu['institution'] }}</h3>
                            @if(!empty($edu['qualification']) && !empty($edu['institution']))
                            <p class="text-sm text-primary font-medium">{{ $edu['institution'] }}</p>
                            @endif
                            @if(!empty($edu['period']))
                            <p class="text-sm text-muted">{{ $edu['period'] }}</p>
                            @endif
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>

        <aside class="space-y-6 lg:sticky lg:top-24 self-start">
            {{-- Skills --}}
            @if(count($skills))
            <div class="card">
                <h3 class="card-title">Skills</h3>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach($skills as $skill)
                    <span class="badge-blue">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Certifications --}}
            @if(count($certs))
            <div class="card">
                <h3 class="card-title">Certifications</h3>
                <ul class="mt-4 divide-y divide-slate-100 text-sm">
                    @foreach($certs as $cert)
                    <li class="py-3 first:pt-0 last:pb-0">
                        <p class="font-medium text-dark">{{ $cert['name'] }}</p>
                        @if(!empty($cert['issuer']) || !empty($cert['year']))
                        <p class="text-muted">{{ collect([$cert['issuer'] ?? null, $cert['year'] ?? null])->filter()->implode(', ') }}</p>
                        @endif
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Contact --}}
            <div class="card">
                <h3 class="card-title">Get in touch</h3>
                <dl class="mt-4 divide-y divide-slate-100 text-sm">
                    @if($member->email)
                    <div class="flex justify-between gap-4 py-3 first:pt-0">
                        <dt class="text-muted">Email</dt>
                        <dd class="font-medium text-right min-w-0 truncate"><a href="mailto:{{ $member->email }}" class="text-primary hover:underline">{{ $member->email }}</a></dd>
                    </div>
                    @endif
                    @if($member->phone)
                    <div class="flex justify-between gap-4 py-3 first:pt-0">
                        <dt class="text-muted">Phone</dt>
                        <dd class="font-medium text-right"><a href="tel:{{ preg_replace('/[^\d+]/', '', $member->phone) }}" class="text-dark hover:text-primary">{{ $member->phone }}</a></dd>
                    </div>
                    @endif
                    @if($member->website)
                    <div class="flex justify-between gap-4 py-3 first:pt-0">
                        <dt class="text-muted">Website</dt>
                        <dd class="font-medium text-right min-w-0 truncate"><a href="{{ $member->website }}" target="_blank" rel="noopener" class="text-primary hover:underline">{{ preg_replace('#^https?://(www\.)?#', '', rtrim($member->website, '/')) }}</a></dd>
                    </div>
                    @endif
                    <div class="flex justify-between gap-4 py-3 first:pt-0">
                        <dt class="text-muted">Company</dt>
                        <dd class="font-medium text-dark text-right">NexaCore Technologies Ltd</dd>
                    </div>
                </dl>

                @if($links)
                <div class="pt-4 mt-1 border-t border-slate-100 flex gap-2">
                    @if(!empty($links['linkedin']))
                    <a href="{{ $links['linkedin'] }}" target="_blank" rel="noopener" aria-label="{{ $member->name }} on LinkedIn" class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 hover:bg-primary hover:text-white flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452z"/></svg>
                    </a>
                    @endif
                    @if(!empty($links['twitter']))
                    <a href="{{ $links['twitter'] }}" target="_blank" rel="noopener" aria-label="{{ $member->name }} on X" class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 hover:bg-primary hover:text-white flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    @endif
                    @if(!empty($links['github']))
                    <a href="{{ $links['github'] }}" target="_blank" rel="noopener" aria-label="{{ $member->name }} on GitHub" class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 hover:bg-primary hover:text-white flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3.997.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.319 3.285-.997 3.285-.997.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg>
                    </a>
                    @endif
                </div>
                @endif
            </div>
        </aside>
    </div>
</section>

{{-- Rest of the team --}}
@if($others->isNotEmpty())
<section class="section bg-white">
    <div class="container-site">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
            <div>
                <span class="eyebrow">The people behind NexaCore</span>
                <h2 class="section-title mt-3">Meet the rest of the team</h2>
            </div>
            <a href="{{ route('about') }}#team" class="text-sm font-semibold text-primary hover:underline">See everyone</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($others as $other)
            <a href="{{ route('team.show', $other) }}" class="group card text-center hover-lift">
                <img src="{{ $other->photo_url }}" alt="{{ $other->name }}" loading="lazy" class="w-20 h-20 mx-auto rounded-full object-cover p-1 bg-white ring-1 ring-slate-200">
                <h3 class="mt-4 font-semibold text-dark group-hover:text-primary transition-colors">{{ $other->name }}</h3>
                <p class="text-sm text-primary font-medium">{{ $other->role }}</p>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
