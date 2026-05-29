@extends('layouts.public')

@section('title', 'Portfolio — NexaCore Technologies Ltd')
@section('description', 'Explore our portfolio of completed projects — websites, mobile apps, software systems, and IT infrastructure.')

@section('content')

{{-- Hero --}}
<section class="bg-gradient-to-r from-dark to-slate-800 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="text-primary font-semibold text-sm uppercase tracking-wider mb-2">Our Work</p>
            <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4">Portfolio</h1>
            <p class="text-xl text-white/70">See what we've built. Real projects. Real results.</p>
        </div>
    </div>
</section>

{{-- Filter --}}
<section class="py-8 bg-white border-b border-slate-100 sticky top-16 z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap gap-2 items-center">
            <a href="{{ route('portfolio') }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ !request('category') ? 'bg-primary text-white' : 'bg-slate-100 text-nexatext hover:bg-primary hover:text-white' }}">All</a>
            @foreach($categories as $category)
            <a href="{{ route('portfolio', ['category' => $category]) }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request('category') === $category ? 'bg-primary text-white' : 'bg-slate-100 text-nexatext hover:bg-primary hover:text-white' }}">
                {{ $category }}
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Grid --}}
<section class="py-16 bg-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($items->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($items as $item)
            <div class="bg-white rounded-xl overflow-hidden border border-slate-100 hover:border-primary transition-all group">
                <div class="aspect-video bg-slate-100 overflow-hidden relative">
                    <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                         onerror="this.src='https://placehold.co/600x400/1D4ED8/white?text={{ urlencode($item->title) }}'">
                    <div class="absolute inset-0 bg-dark/0 group-hover:bg-dark/20 transition-colors"></div>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-semibold text-primary bg-primary/10 px-2 py-1 rounded-full">{{ $item->category }}</span>
                        @if($item->completion_date)
                        <span class="text-xs text-muted">{{ $item->completion_date->format('M Y') }}</span>
                        @endif
                    </div>
                    <h3 class="font-semibold text-dark mb-2">{{ $item->title }}</h3>
                    <p class="text-sm text-muted line-clamp-2 mb-3">{{ $item->description }}</p>
                    @if($item->technologies && count($item->technologies) > 0)
                    <div class="flex flex-wrap gap-1 mb-3">
                        @foreach(array_slice($item->technologies, 0, 4) as $tech)
                        <span class="text-xs bg-slate-100 text-muted px-2 py-0.5 rounded">{{ $tech }}</span>
                        @endforeach
                    </div>
                    @endif
                    <a href="{{ route('portfolio.show', $item->id) }}" class="inline-flex items-center gap-1 text-primary text-sm font-medium hover:gap-2 transition-all">
                        View Details <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-10">{{ $items->withQueryString()->links() }}</div>
        @else
        <div class="text-center py-20">
            <svg class="w-16 h-16 text-muted/30 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <p class="text-muted text-lg">No projects found in this category.</p>
            <a href="{{ route('portfolio') }}" class="btn-primary mt-4">View All Projects</a>
        </div>
        @endif
    </div>
</section>

@endsection
