@extends('layouts.public')

@section('title', 'Blog')
@section('description', 'Tech tips, industry news and company updates from the NexaCore Technologies team.')
{{-- Search and tag result pages are thin duplicates of the main listing: keep them out of the index but let crawlers follow the links. --}}
@if(request()->filled('search') || request()->filled('tag'))
@section('robots', 'noindex, follow')
@endif

@section('content')

@include('partials.page-hero', [
    'eyebrow' => 'Tech insights',
    'title' => 'The NexaCore blog',
    'subtitle' => 'Practical tech tips, industry news and company updates for growing businesses.',
    'crumbs' => ['Blog' => null],
])

<section class="section pt-10 sm:pt-12 bg-background">
    <div class="container-site">
        {{-- Search + categories --}}
        <div class="flex flex-col lg:flex-row lg:items-center gap-4 mb-8 sm:mb-10">
            <form method="GET" action="{{ route('blog') }}" class="relative flex-1 lg:max-w-md" role="search">
                @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search articles…" aria-label="Search articles"
                       class="input pl-11 pr-24 py-3 rounded-full">
                <button type="submit" class="absolute right-1.5 top-1/2 -translate-y-1/2 btn-primary btn-sm rounded-full">Search</button>
            </form>

            <nav class="lg:ml-auto -mx-4 px-4 sm:mx-0 sm:px-0 overflow-x-auto" data-scroll-x aria-label="Categories">
                <div class="flex sm:flex-wrap gap-2 w-max sm:w-auto">
                    @php $pill = 'inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-colors'; @endphp
                    <a href="{{ route('blog') }}" class="{{ $pill }} {{ !request('category') ? 'bg-dark text-white' : 'bg-white ring-1 ring-slate-200 text-slate-600 hover:text-primary hover:ring-primary/40' }}">All</a>
                    @foreach($categories as $cat)
                    <a href="{{ route('blog', ['category' => $cat->slug]) }}" class="{{ $pill }} {{ request('category') === $cat->slug ? 'bg-dark text-white' : 'bg-white ring-1 ring-slate-200 text-slate-600 hover:text-primary hover:ring-primary/40' }}">
                        {{ $cat->name }} <span class="text-xs opacity-60">{{ $cat->posts_count }}</span>
                    </a>
                    @endforeach
                </div>
            </nav>
        </div>

        @if(request()->hasAny(['search', 'tag']) && (request('search') || request('tag')))
        <div class="flex flex-wrap items-center gap-3 mb-6 text-sm">
            <span class="text-muted">
                {{ $posts->total() }} {{ \Illuminate\Support\Str::plural('result', $posts->total()) }}
                @if(request('search')) for <span class="font-semibold text-dark">“{{ request('search') }}”</span>@endif
                @if(request('tag')) tagged <span class="font-semibold text-dark">#{{ request('tag') }}</span>@endif
            </span>
            <a href="{{ route('blog') }}" class="font-medium text-primary hover:text-accent">Clear</a>
        </div>
        @endif

        @if($posts->count() > 0)
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($posts as $post)
            <article class="group card-flush hover-lift flex flex-col relative">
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
                    <h2 class="mt-3 text-lg font-semibold text-dark leading-snug line-clamp-2 group-hover:text-primary transition-colors">
                        <a href="{{ route('blog.show', $post->slug) }}" class="after:absolute after:inset-0">{{ $post->title }}</a>
                    </h2>
                    <p class="mt-2 text-sm text-muted line-clamp-3 flex-1">{{ $post->excerpt }}</p>
                    <div class="mt-5 flex items-center gap-2.5 pt-4 border-t border-slate-100">
                        <span class="w-7 h-7 rounded-full bg-gradient-to-br from-primary to-sky-500 text-white text-xs font-semibold flex items-center justify-center">{{ substr($post->author->name, 0, 1) }}</span>
                        <span class="text-xs font-medium text-slate-600">{{ $post->author->name }}</span>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
        <div class="mt-12">{{ $posts->withQueryString()->links() }}</div>
        @else
        <div class="card empty-state">
            <div class="empty-state-icon">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z"/></svg>
            </div>
            <p class="font-medium text-dark">No articles found</p>
            <p class="mt-1 text-sm text-muted">Try a different search term or category.</p>
            <a href="{{ route('blog') }}" class="btn-primary mt-5">View all posts</a>
        </div>
        @endif
    </div>
</section>

@endsection
