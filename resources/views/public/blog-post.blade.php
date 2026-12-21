@extends('layouts.public')

@section('title', $post->title)
@section('description', \Illuminate\Support\Str::limit($post->excerpt ?: strip_tags($post->content), 155))
@section('og_image', $post->featured_image_url)
@section('og_type', 'article')

@push('meta')
    @if($post->published_at)<meta property="article:published_time" content="{{ $post->published_at->toAtomString() }}">@endif
    <meta property="article:modified_time" content="{{ $post->updated_at->toAtomString() }}">
    @if($post->category)<meta property="article:section" content="{{ $post->category->name }}">@endif
    @foreach((array) $post->tags as $tag)<meta property="article:tag" content="{{ $tag }}">@endforeach
@endpush

@push('schema')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        array_filter([
            '@type' => 'BlogPosting',
            'mainEntityOfPage' => route('blog.show', $post->slug),
            'headline' => \Illuminate\Support\Str::limit($post->title, 110, ''),
            'description' => \Illuminate\Support\Str::limit($post->excerpt ?: strip_tags($post->content), 155),
            'image' => [$post->featured_image_url],
            'datePublished' => $post->published_at?->toAtomString(),
            'dateModified' => $post->updated_at->toAtomString(),
            'author' => ['@type' => 'Person', 'name' => $post->author->name],
            'publisher' => ['@id' => url('/') . '#organization'],
            'articleSection' => $post->category?->name,
            'keywords' => $post->tags ? implode(', ', (array) $post->tags) : null,
            'wordCount' => str_word_count(strip_tags($post->content)),
            'inLanguage' => 'en-KE',
        ]),
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => route('blog')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title, 'item' => route('blog.show', $post->slug)],
            ],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
@php
    $readMinutes = max(1, (int) ceil(str_word_count(strip_tags($post->content)) / 220));
@endphp

<article>
    <header class="page-hero">
        <div class="absolute inset-0 bg-grid opacity-70 [mask-image:radial-gradient(ellipse_at_top,black_20%,transparent_70%)]"></div>
        <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[36rem] h-[24rem] max-w-full rounded-full bg-primary/25 blur-[110px] pointer-events-none"></div>
        <div class="relative max-w-3xl mx-auto px-4 sm:px-6 pt-10 sm:pt-14 pb-24 sm:pb-32 text-center">
            <a href="{{ route('blog') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-400 hover:text-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                All articles
            </a>
            @if($post->category)
            <div class="mt-6">
                <a href="{{ route('blog', ['category' => $post->category->slug]) }}" class="badge bg-primary/20 text-sky-300 ring-primary/40 hover:bg-primary/30">{{ $post->category->name }}</a>
            </div>
            @endif
            <h1 class="mt-4 text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight leading-tight">{{ $post->title }}</h1>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-sm text-slate-400">
                <span class="inline-flex items-center gap-2">
                    <span class="w-7 h-7 rounded-full bg-gradient-to-br from-primary to-sky-500 text-white text-xs font-semibold flex items-center justify-center">{{ substr($post->author->name, 0, 1) }}</span>
                    <span class="text-slate-200">{{ $post->author->name }}</span>
                </span>
                <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('F j, Y') }}</time>
                <span>{{ $readMinutes }} min read</span>
                <span class="hidden sm:inline">{{ number_format($post->views) }} views</span>
            </div>
        </div>
    </header>

    <div class="bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            <div class="-mt-16 sm:-mt-24 relative rounded-2xl sm:rounded-3xl overflow-hidden bg-slate-100 shadow-2xl shadow-slate-900/20 aspect-[16/9]">
                <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover"
                     onerror="this.src='https://placehold.co/1200x675/1D4ED8/white?text=Blog'">
            </div>
        </div>

        <div class="max-w-3xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
            <div class="prose-nexa sm:prose-lg">
                {!! $post->content !!}
            </div>

            @if($post->tags && count($post->tags) > 0)
            <div class="mt-10 pt-8 border-t border-slate-100 flex flex-wrap items-center gap-2">
                <span class="text-sm font-medium text-dark mr-1">Tags:</span>
                @foreach($post->tags as $tag)
                <a href="{{ route('blog', ['tag' => $tag]) }}" class="text-sm bg-slate-100 text-slate-600 hover:bg-primary hover:text-white px-3 py-1 rounded-full transition-colors">#{{ $tag }}</a>
                @endforeach
            </div>
            @endif

            {{-- Share --}}
            @php $shareUrl = urlencode(url()->current()); $shareText = urlencode($post->title); @endphp
            <div class="mt-8 flex flex-wrap items-center gap-2">
                <span class="text-sm font-medium text-dark mr-1">Share:</span>
                <a href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank" rel="noopener" class="btn-secondary btn-sm">WhatsApp</a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" class="btn-secondary btn-sm">LinkedIn</a>
                <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareText }}" target="_blank" rel="noopener" class="btn-secondary btn-sm">X</a>
            </div>
        </div>
    </div>
</article>

{{-- Comments --}}
<section class="bg-background py-14 sm:py-16">
    <div class="max-w-3xl mx-auto px-4 sm:px-6">
        <h2 class="text-2xl font-bold text-dark tracking-tight">
            Comments <span class="text-muted font-medium">({{ $post->comments->count() }})</span>
        </h2>

        @if($post->comments->count() > 0)
        <ul class="mt-6 space-y-4">
            @foreach($post->comments as $comment)
            <li class="card flex items-start gap-4">
                <span class="w-10 h-10 rounded-full bg-primary/10 text-primary font-semibold flex items-center justify-center flex-shrink-0">{{ strtoupper(substr($comment->name, 0, 1)) }}</span>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-baseline gap-x-2">
                        <span class="font-semibold text-dark text-sm">{{ $comment->name }}</span>
                        <time class="text-xs text-muted" datetime="{{ $comment->created_at->toIso8601String() }}">{{ $comment->created_at->diffForHumans() }}</time>
                    </div>
                    <p class="mt-1.5 text-sm text-slate-600 leading-relaxed break-words">{{ $comment->body }}</p>
                </div>
            </li>
            @endforeach
        </ul>
        @else
        <p class="mt-3 text-muted">No comments yet — be the first to share your thoughts.</p>
        @endif

        <div class="card mt-8 lg:p-8">
            <h3 class="card-title">Leave a comment</h3>
            <p class="mt-1 text-sm text-muted">Your email won't be published. Comments are reviewed before they appear.</p>
            <form method="POST" action="{{ route('blog.comment', $post->slug) }}" class="mt-6 space-y-5">
                @csrf
                <x-honeypot />
                <div class="form-grid">
                    <div>
                        <label for="c-name" class="label">Name <span class="text-red-500">*</span></label>
                        <input id="c-name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" class="input @error('name') border-red-400 @enderror">
                        @error('name') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="c-email" class="label">Email <span class="text-red-500">*</span></label>
                        <input id="c-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="input @error('email') border-red-400 @enderror">
                        @error('email') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div>
                    <label for="c-body" class="label">Comment <span class="text-red-500">*</span></label>
                    <textarea id="c-body" name="body" rows="4" required class="input @error('body') border-red-400 @enderror">{{ old('body') }}</textarea>
                    @error('body') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="btn-primary w-full sm:w-auto">Post comment</button>
            </form>
        </div>
    </div>
</section>

@if($related->count() > 0)
<section class="bg-white py-14 sm:py-16">
    <div class="container-site">
        <div class="flex items-end justify-between gap-4 mb-6">
            <h2 class="text-2xl font-bold text-dark tracking-tight">Keep reading</h2>
            <a href="{{ route('blog') }}" class="card-link">All articles →</a>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($related as $r)
            <a href="{{ route('blog.show', $r->slug) }}" class="group card-flush hover-lift block {{ $loop->last && $loop->count === 3 ? 'sm:col-span-2 lg:col-span-1' : '' }}">
                <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                    <img src="{{ $r->featured_image_url }}" alt="{{ $r->title }}" loading="lazy"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                         onerror="this.src='https://placehold.co/800x500/1D4ED8/white?text=Blog'">
                </div>
                <div class="p-5">
                    <time class="text-xs text-muted">{{ $r->published_at?->format('M j, Y') }}</time>
                    <p class="mt-1 font-semibold text-dark leading-snug line-clamp-2 group-hover:text-primary transition-colors">{{ $r->title }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
