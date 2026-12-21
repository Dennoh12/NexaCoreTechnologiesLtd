@extends('layouts.public')

@section('title', $item->title . ' — Portfolio')
@section('description', \Illuminate\Support\Str::limit($item->description, 155))
@section('og_image', $item->thumbnail_url)

@push('schema')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        array_filter([
            '@type' => 'CreativeWork',
            'name' => $item->title,
            'url' => route('portfolio.show', $item->id),
            'description' => \Illuminate\Support\Str::limit($item->description, 300),
            'image' => $item->thumbnail_url,
            'genre' => $item->category,
            'keywords' => $item->technologies ? implode(', ', (array) $item->technologies) : null,
            'dateCreated' => $item->completion_date?->toDateString(),
            'creator' => ['@id' => url('/') . '#organization'],
            'sameAs' => $item->live_url ?: null,
        ]),
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Portfolio', 'item' => route('portfolio')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $item->title, 'item' => route('portfolio.show', $item->id)],
            ],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')

<section class="page-hero">
    <div class="absolute inset-0 bg-grid opacity-70 [mask-image:radial-gradient(ellipse_at_top_left,black_20%,transparent_70%)]"></div>
    <div class="absolute -top-32 -right-24 w-[28rem] h-[28rem] max-w-full rounded-full bg-primary/30 blur-[110px] pointer-events-none"></div>
    <div class="relative container-site pt-10 sm:pt-14 pb-28 sm:pb-36 lg:pb-44">
        <nav aria-label="Breadcrumb" class="mb-6">
            <ol class="flex flex-wrap items-center gap-1.5 text-sm text-slate-400">
                <li><a href="{{ route('home') }}" class="hover:text-white">Home</a></li>
                <li class="flex items-center gap-1.5"><span class="text-slate-600">/</span><a href="{{ route('portfolio') }}" class="hover:text-white">Portfolio</a></li>
                <li class="flex items-center gap-1.5 min-w-0"><span class="text-slate-600">/</span><span class="text-slate-300 truncate max-w-[12rem] sm:max-w-md">{{ $item->title }}</span></li>
            </ol>
        </nav>
        <div class="max-w-3xl">
            <div class="flex flex-wrap items-center gap-3">
                <span class="badge bg-primary/20 text-sky-300 ring-primary/40">{{ $item->category }}</span>
                @if($item->completion_date)
                <span class="text-sm text-slate-400">Completed {{ $item->completion_date->format('F Y') }}</span>
                @endif
            </div>
            <h1 class="mt-4">{{ $item->title }}</h1>
            @if($item->client_name)
            <p>Built for {{ $item->client_name }}</p>
            @endif
        </div>
    </div>
</section>

<section class="bg-background pb-16 sm:pb-20 lg:pb-24">
    <div class="container-site">
        <div class="-mt-20 sm:-mt-28 lg:-mt-36 relative rounded-2xl sm:rounded-3xl overflow-hidden bg-slate-100 shadow-2xl shadow-slate-900/20 ring-1 ring-slate-900/5">
            <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" class="w-full max-h-[640px] object-cover"
                 onerror="this.src='https://placehold.co/1400x800/1D4ED8/white?text={{ urlencode($item->title) }}'">
        </div>

        <div class="mt-10 lg:mt-14 grid lg:grid-cols-3 gap-8 lg:gap-10">
            <div class="lg:col-span-2 space-y-8">
                <div class="card lg:p-8">
                    <h2 class="text-xl font-bold text-dark">Project overview</h2>
                    <div class="mt-4 text-slate-600 leading-relaxed whitespace-pre-line">{{ $item->description }}</div>
                </div>

                @if($item->gallery && count($item->gallery) > 0)
                <div>
                    <h2 class="text-xl font-bold text-dark mb-4">Gallery</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
                        @foreach($item->gallery as $img)
                        <a href="{{ asset('storage/' . $img) }}" target="_blank" class="group block rounded-xl overflow-hidden bg-slate-100 aspect-[4/3] ring-1 ring-slate-200">
                            <img src="{{ asset('storage/' . $img) }}" alt="{{ $item->title }} screenshot {{ $loop->iteration }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <aside class="space-y-6 lg:sticky lg:top-24 self-start">
                <div class="card">
                    <h3 class="card-title">Project details</h3>
                    <dl class="mt-4 divide-y divide-slate-100 text-sm">
                        <div class="flex justify-between gap-4 py-3 first:pt-0">
                            <dt class="text-muted">Category</dt>
                            <dd class="font-medium text-dark text-right">{{ $item->category }}</dd>
                        </div>
                        @if($item->client_name)
                        <div class="flex justify-between gap-4 py-3">
                            <dt class="text-muted">Client</dt>
                            <dd class="font-medium text-dark text-right">{{ $item->client_name }}</dd>
                        </div>
                        @endif
                        @if($item->completion_date)
                        <div class="flex justify-between gap-4 py-3">
                            <dt class="text-muted">Completed</dt>
                            <dd class="font-medium text-dark text-right">{{ $item->completion_date->format('M j, Y') }}</dd>
                        </div>
                        @endif
                    </dl>
                    @if($item->technologies && count($item->technologies) > 0)
                    <div class="pt-4 mt-1 border-t border-slate-100">
                        <p class="text-sm text-muted mb-3">Technologies</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($item->technologies as $tech)
                            <span class="badge-blue">{{ $tech }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    @if($item->live_url)
                    <a href="{{ $item->live_url }}" target="_blank" rel="noopener" class="btn-secondary w-full mt-6">
                        Visit live site
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                    </a>
                    @endif
                </div>

                <div class="rounded-2xl bg-gradient-to-br from-dark to-slate-800 text-white p-6">
                    <h3 class="font-bold text-lg">Like what you see?</h3>
                    <p class="mt-1.5 text-sm text-slate-300">Let's build something great for your business too.</p>
                    <a href="{{ route('quote') }}" class="btn-primary w-full mt-5">Start your project</a>
                </div>
            </aside>
        </div>

        @if($related->count() > 0)
        <div class="mt-16 lg:mt-20">
            <div class="flex items-end justify-between gap-4 mb-6">
                <h2 class="text-2xl font-bold text-dark tracking-tight">More projects</h2>
                <a href="{{ route('portfolio') }}" class="card-link">View all →</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($related as $r)
                <a href="{{ route('portfolio.show', $r->id) }}" class="group card-flush hover-lift block {{ $loop->last && $loop->count === 3 ? 'sm:col-span-2 lg:col-span-1' : '' }}">
                    <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                        <img src="{{ $r->thumbnail_url }}" alt="{{ $r->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" onerror="this.src='https://placehold.co/800x500/1D4ED8/white?text={{ urlencode($r->title) }}'">
                    </div>
                    <div class="p-5">
                        <span class="text-xs font-semibold text-primary">{{ $r->category }}</span>
                        <p class="mt-1 font-semibold text-dark group-hover:text-primary transition-colors">{{ $r->title }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

@endsection
