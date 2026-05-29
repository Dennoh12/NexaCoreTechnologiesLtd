@extends('layouts.public')

@section('title', $post->title . ' — NexaCore Blog')

@section('content')

<section class="bg-gradient-to-r from-dark to-slate-800 py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('blog') }}" class="inline-flex items-center gap-2 text-white/60 hover:text-white text-sm mb-4 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Blog
        </a>
        @if($post->category)
        <a href="{{ route('blog', ['category' => $post->category->slug]) }}" class="inline-block text-xs font-semibold text-white bg-primary px-3 py-1 rounded-full mb-3">{{ $post->category->name }}</a>
        @endif
        <h1 class="text-3xl sm:text-4xl font-bold text-white mb-4">{{ $post->title }}</h1>
        <div class="flex flex-wrap items-center gap-4 text-white/60 text-sm">
            <span>By {{ $post->author->name }}</span>
            <span>{{ $post->published_at?->format('d/m/Y') }}</span>
            <span>{{ number_format($post->views) }} views</span>
        </div>
    </div>
</section>

<section class="py-16 bg-background">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Featured Image --}}
        <div class="rounded-xl overflow-hidden mb-10">
            <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}"
                 class="w-full" onerror="this.src='https://placehold.co/800x400/1D4ED8/white?text=Blog'">
        </div>

        {{-- Content --}}
        <div class="bg-white rounded-xl border border-slate-100 p-8 mb-8 prose prose-slate max-w-none
                    prose-headings:text-dark prose-a:text-primary">
            {!! $post->content !!}
        </div>

        {{-- Tags --}}
        @if($post->tags && count($post->tags) > 0)
        <div class="flex flex-wrap gap-2 mb-8">
            @foreach($post->tags as $tag)
            <a href="{{ route('blog', ['tag' => $tag]) }}" class="text-sm bg-slate-100 text-muted hover:bg-primary hover:text-white px-3 py-1 rounded-full transition-colors">
                #{{ $tag }}
            </a>
            @endforeach
        </div>
        @endif

        {{-- Comments --}}
        <div class="card mb-8">
            <h2 class="text-xl font-bold text-dark mb-6">Comments ({{ $post->comments->count() }})</h2>
            @if($post->comments->count() > 0)
            <div class="space-y-4 mb-6">
                @foreach($post->comments as $comment)
                <div class="flex items-start gap-3 pb-4 border-b border-slate-50 last:border-0">
                    <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center font-semibold text-primary flex-shrink-0">
                        {{ substr($comment->name, 0, 1) }}
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="font-medium text-dark text-sm">{{ $comment->name }}</span>
                            <span class="text-xs text-muted">{{ $comment->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <p class="text-sm text-muted">{{ $comment->body }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-muted text-sm mb-6">No comments yet. Be the first!</p>
            @endif

            {{-- Comment Form --}}
            <h3 class="font-semibold text-dark mb-4">Leave a Comment</h3>
            <form method="POST" action="{{ route('blog.comment', $post->slug) }}" class="space-y-4">
                @csrf
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="label">Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="input">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label">Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="input">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div>
                    <label class="label">Comment *</label>
                    <textarea name="body" rows="4" required class="input">{{ old('body') }}</textarea>
                    @error('body') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="btn-primary">Submit Comment</button>
            </form>
        </div>

        {{-- Related Posts --}}
        @if($related->count() > 0)
        <div>
            <h2 class="text-xl font-bold text-dark mb-6">Related Articles</h2>
            <div class="grid sm:grid-cols-3 gap-6">
                @foreach($related as $r)
                <a href="{{ route('blog.show', $r->slug) }}" class="bg-white rounded-xl overflow-hidden border border-slate-100 hover:border-primary transition-all group block">
                    <div class="aspect-video bg-slate-100 overflow-hidden">
                        <img src="{{ $r->featured_image_url }}" alt="{{ $r->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform"
                             onerror="this.src='https://placehold.co/400x250/1D4ED8/white?text=Blog'">
                    </div>
                    <div class="p-4">
                        <p class="font-semibold text-dark text-sm line-clamp-2 group-hover:text-primary transition-colors">{{ $r->title }}</p>
                        <p class="text-xs text-muted mt-1">{{ $r->published_at?->format('d/m/Y') }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

@endsection
