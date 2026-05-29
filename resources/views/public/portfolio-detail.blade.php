@extends('layouts.public')

@section('title', $item->title . ' — Portfolio — NexaCore Technologies Ltd')

@section('content')

<section class="bg-gradient-to-r from-dark to-slate-800 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('portfolio') }}" class="inline-flex items-center gap-2 text-white/60 hover:text-white text-sm mb-4 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Portfolio
        </a>
        <div class="flex flex-wrap items-center gap-3 mb-3">
            <span class="text-xs font-semibold text-white bg-primary px-3 py-1 rounded-full">{{ $item->category }}</span>
            @if($item->completion_date)
            <span class="text-white/60 text-sm">Completed {{ $item->completion_date->format('F Y') }}</span>
            @endif
        </div>
        <h1 class="text-4xl font-bold text-white">{{ $item->title }}</h1>
        @if($item->client_name)
        <p class="text-white/60 mt-2">Client: {{ $item->client_name }}</p>
        @endif
    </div>
</section>

<section class="py-16 bg-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-10">
            <div class="lg:col-span-2">
                {{-- Main image --}}
                <div class="rounded-xl overflow-hidden mb-6 bg-slate-100">
                    <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}"
                         class="w-full"
                         onerror="this.src='https://placehold.co/800x500/1D4ED8/white?text={{ urlencode($item->title) }}'">
                </div>

                {{-- Gallery --}}
                @if($item->gallery && count($item->gallery) > 0)
                <div class="grid grid-cols-3 gap-3 mb-6">
                    @foreach($item->gallery as $img)
                    <div class="rounded-lg overflow-hidden bg-slate-100 aspect-video">
                        <img src="{{ asset('storage/' . $img) }}" alt="Gallery" class="w-full h-full object-cover">
                    </div>
                    @endforeach
                </div>
                @endif

                <div class="card">
                    <h2 class="text-xl font-bold text-dark mb-4">Project Overview</h2>
                    <p class="text-muted leading-relaxed">{{ $item->description }}</p>
                </div>
            </div>

            <div class="space-y-6">
                {{-- Tech Stack --}}
                @if($item->technologies && count($item->technologies) > 0)
                <div class="card">
                    <h3 class="font-semibold text-dark mb-3">Technologies Used</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($item->technologies as $tech)
                        <span class="text-sm bg-primary/10 text-primary px-3 py-1 rounded-full font-medium">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Project Info --}}
                <div class="card">
                    <h3 class="font-semibold text-dark mb-3">Project Details</h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-xs text-muted font-medium uppercase">Category</dt>
                            <dd class="text-sm text-nexatext font-medium">{{ $item->category }}</dd>
                        </div>
                        @if($item->client_name)
                        <div>
                            <dt class="text-xs text-muted font-medium uppercase">Client</dt>
                            <dd class="text-sm text-nexatext font-medium">{{ $item->client_name }}</dd>
                        </div>
                        @endif
                        @if($item->completion_date)
                        <div>
                            <dt class="text-xs text-muted font-medium uppercase">Completed</dt>
                            <dd class="text-sm text-nexatext font-medium">{{ $item->completion_date->format('d/m/Y') }}</dd>
                        </div>
                        @endif
                        @if($item->live_url)
                        <div>
                            <dt class="text-xs text-muted font-medium uppercase">Live URL</dt>
                            <dd><a href="{{ $item->live_url }}" target="_blank" class="text-sm text-primary hover:underline break-all">{{ $item->live_url }}</a></dd>
                        </div>
                        @endif
                    </dl>
                </div>

                {{-- CTA --}}
                <div class="card bg-primary border-0 text-white text-center">
                    <h3 class="font-bold text-lg mb-2">Like What You See?</h3>
                    <p class="text-white/80 text-sm mb-4">Let us build something amazing for your business too.</p>
                    <a href="{{ route('quote') }}" class="block w-full py-3 bg-white text-primary font-bold rounded-lg hover:bg-slate-100 transition-colors">Get a Free Quote</a>
                </div>
            </div>
        </div>

        {{-- Related --}}
        @if($related->count() > 0)
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-dark mb-6">Related Projects</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                @foreach($related as $r)
                <a href="{{ route('portfolio.show', $r->id) }}" class="bg-white rounded-xl overflow-hidden border border-slate-100 hover:border-primary transition-all group block">
                    <div class="aspect-video bg-slate-100 overflow-hidden">
                        <img src="{{ $r->thumbnail_url }}" alt="{{ $r->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" onerror="this.src='https://placehold.co/400x250/1D4ED8/white?text={{ urlencode($r->title) }}'">
                    </div>
                    <div class="p-4">
                        <span class="text-xs text-primary font-medium">{{ $r->category }}</span>
                        <p class="font-semibold text-dark mt-1">{{ $r->title }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

@endsection
