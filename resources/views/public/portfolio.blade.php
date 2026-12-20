@extends('layouts.public')

@section('title', 'Portfolio')
@section('description', 'Explore our portfolio of completed projects — websites, mobile apps, software systems, and IT infrastructure.')

@section('content')

@include('partials.page-hero', [
    'eyebrow' => 'Our work',
    'title' => 'Real projects. Real results.',
    'subtitle' => "A selection of websites, apps and systems we've designed, built and launched for our clients.",
    'crumbs' => ['Portfolio' => null],
])

<section class="section pt-10 sm:pt-12 bg-background">
    <div class="container-site">
        {{-- Category filter --}}
        @if($categories->count() > 0)
        <nav class="mb-8 sm:mb-10 -mx-4 px-4 sm:mx-0 sm:px-0 overflow-x-auto" data-scroll-x aria-label="Filter by category">
            <div class="flex sm:flex-wrap gap-2 w-max sm:w-auto">
                @php $pill = 'px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-colors'; @endphp
                <a href="{{ route('portfolio') }}" class="{{ $pill }} {{ !request('category') ? 'bg-dark text-white shadow-sm' : 'bg-white ring-1 ring-slate-200 text-slate-600 hover:ring-primary/40 hover:text-primary' }}">All projects</a>
                @foreach($categories as $category)
                <a href="{{ route('portfolio', ['category' => $category]) }}" class="{{ $pill }} {{ request('category') === $category ? 'bg-dark text-white shadow-sm' : 'bg-white ring-1 ring-slate-200 text-slate-600 hover:ring-primary/40 hover:text-primary' }}">{{ $category }}</a>
                @endforeach
            </div>
        </nav>
        @endif

        @if($items->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($items as $item)
            <article class="group card-flush hover-lift flex flex-col relative">
                <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                    <img src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}" loading="lazy"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                         onerror="this.src='https://placehold.co/800x500/1D4ED8/white?text={{ urlencode($item->title) }}'">
                </div>
                <div class="p-5 sm:p-6 flex-1 flex flex-col">
                    <div class="flex items-center justify-between gap-3">
                        <span class="badge-blue">{{ $item->category }}</span>
                        @if($item->completion_date)
                        <span class="text-xs text-muted">{{ $item->completion_date->format('M Y') }}</span>
                        @endif
                    </div>
                    <h2 class="mt-3 text-lg font-semibold text-dark group-hover:text-primary transition-colors">
                        <a href="{{ route('portfolio.show', $item->id) }}" class="after:absolute after:inset-0">{{ $item->title }}</a>
                    </h2>
                    <p class="mt-1.5 text-sm text-muted line-clamp-2 flex-1">{{ $item->description }}</p>
                    @if($item->technologies && count($item->technologies) > 0)
                    <div class="mt-4 flex flex-wrap gap-1.5">
                        @foreach(array_slice($item->technologies, 0, 4) as $tech)
                        <span class="text-xs font-medium bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md">{{ $tech }}</span>
                        @endforeach
                        @if(count($item->technologies) > 4)
                        <span class="text-xs font-medium text-muted px-1 py-0.5">+{{ count($item->technologies) - 4 }}</span>
                        @endif
                    </div>
                    @endif
                </div>
            </article>
            @endforeach
        </div>
        <div class="mt-12">{{ $items->withQueryString()->links() }}</div>
        @else
        <div class="card empty-state">
            <div class="empty-state-icon">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
            </div>
            <p class="font-medium text-dark">No projects in this category yet</p>
            <p class="mt-1 text-sm text-muted">Try another category or browse everything we've built.</p>
            <a href="{{ route('portfolio') }}" class="btn-primary mt-5">View all projects</a>
        </div>
        @endif
    </div>
</section>

@endsection
