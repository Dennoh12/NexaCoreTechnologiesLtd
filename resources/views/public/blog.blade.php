@extends('layouts.public')

@section('title', 'Blog — NexaCore Technologies Ltd')

@section('content')

<section class="bg-gradient-to-r from-dark to-slate-800 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="text-primary font-semibold text-sm uppercase tracking-wider mb-2">Tech Insights</p>
            <h1 class="text-4xl sm:text-5xl font-bold text-white mb-4">Our Blog</h1>
            <p class="text-xl text-white/70">Tech tips, industry news, and company updates.</p>
        </div>
    </div>
</section>

<section class="py-16 bg-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-4 gap-10">
            {{-- Posts --}}
            <div class="lg:col-span-3">
                {{-- Search & Filter --}}
                <form method="GET" action="{{ route('blog') }}" class="flex gap-3 mb-8">
                    <div class="flex-1">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search articles..."
                               class="input w-full">
                    </div>
                    <button type="submit" class="btn-primary btn-sm">Search</button>
                    @if(request()->hasAny(['search','category','tag']))
                    <a href="{{ route('blog') }}" class="btn-secondary btn-sm">Clear</a>
                    @endif
                </form>

                @if($posts->count() > 0)
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($posts as $post)
                    <article class="bg-white rounded-xl overflow-hidden border border-slate-100 hover:border-primary transition-all group">
                        <a href="{{ route('blog.show', $post->slug) }}" class="block">
                            <div class="aspect-video bg-slate-100 overflow-hidden">
                                <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                     onerror="this.src='https://placehold.co/600x400/1D4ED8/white?text=Blog'">
                            </div>
                        </a>
                        <div class="p-5">
                            @if($post->category)
                            <a href="{{ route('blog', ['category' => $post->category->slug]) }}" class="text-xs font-semibold text-primary bg-primary/10 px-2 py-1 rounded-full hover:bg-primary hover:text-white transition-colors">
                                {{ $post->category->name }}
                            </a>
                            @endif
                            <h2 class="font-semibold text-dark mt-3 mb-2 line-clamp-2 group-hover:text-primary transition-colors">
                                <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                            </h2>
                            <p class="text-sm text-muted line-clamp-2 mb-3">{{ $post->excerpt }}</p>
                            <div class="flex items-center justify-between text-xs text-muted border-t border-slate-50 pt-3">
                                <span>{{ $post->author->name }}</span>
                                <span>{{ $post->published_at?->format('d/m/Y') }}</span>
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>
                <div class="mt-8">{{ $posts->withQueryString()->links() }}</div>
                @else
                <div class="text-center py-20">
                    <p class="text-muted text-lg">No articles found.</p>
                    <a href="{{ route('blog') }}" class="btn-primary mt-4">View All Posts</a>
                </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                <div class="card">
                    <h3 class="font-semibold text-dark mb-4">Categories</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('blog') }}" class="flex justify-between items-center text-sm text-nexatext hover:text-primary transition-colors {{ !request('category') ? 'font-medium text-primary' : '' }}">
                                <span>All Posts</span>
                                <span class="text-muted">{{ $posts->total() }}</span>
                            </a>
                        </li>
                        @foreach($categories as $cat)
                        <li>
                            <a href="{{ route('blog', ['category' => $cat->slug]) }}" class="flex justify-between items-center text-sm text-nexatext hover:text-primary transition-colors {{ request('category') === $cat->slug ? 'font-medium text-primary' : '' }}">
                                <span>{{ $cat->name }}</span>
                                <span class="text-muted">{{ $cat->posts_count }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="card bg-primary border-0 text-white text-center">
                    <h3 class="font-bold mb-2">Need IT Help?</h3>
                    <p class="text-white/80 text-sm mb-4">Get a free consultation for your project today.</p>
                    <a href="{{ route('quote') }}" class="block py-2 bg-white text-primary font-bold rounded-lg text-sm hover:bg-slate-100 transition-colors">Get Free Quote</a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
