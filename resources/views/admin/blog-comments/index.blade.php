@extends('layouts.admin')
@section('title', 'Blog Comments')
@section('page-title', 'Blog Comments')

@section('content')

<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <p class="text-sm text-muted">{{ $pendingCount }} awaiting approval</p>
    <div class="flex gap-2">
        @foreach(['pending' => 'Pending', 'approved' => 'Approved', 'all' => 'All'] as $key => $label)
        <a href="{{ route('admin.blog-comments.index', ['status' => $key]) }}"
           class="{{ $status === $key ? 'btn-primary' : 'btn-secondary' }} btn-sm">{{ $label }}</a>
        @endforeach
    </div>
</div>

<div class="space-y-3">
    @forelse($comments as $comment)
    <div class="card">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="font-semibold text-dark text-sm">
                    {{ $comment->name }}
                    <span class="font-normal text-muted">&lt;{{ $comment->email }}&gt;</span>
                </p>
                <p class="text-xs text-muted mt-0.5">
                    on
                    @if($comment->post)
                    <a href="{{ route('blog.show', $comment->post->slug) }}" target="_blank" class="text-primary hover:underline">{{ $comment->post->title }}</a>
                    @else
                    a deleted post
                    @endif
                    &middot; {{ $comment->created_at->format('d M Y, H:i') }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                @if($comment->is_approved)
                <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">Approved</span>
                <form method="POST" action="{{ route('admin.blog-comments.unapprove', $comment) }}">
                    @csrf @method('PUT')
                    <button type="submit" class="btn-secondary btn-sm">Hide</button>
                </form>
                @else
                <form method="POST" action="{{ route('admin.blog-comments.approve', $comment) }}">
                    @csrf @method('PUT')
                    <button type="submit" class="btn-primary btn-sm">Approve</button>
                </form>
                @endif
                <form method="POST" action="{{ route('admin.blog-comments.destroy', $comment) }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-danger btn-sm" data-confirm="Delete this comment?">Delete</button>
                </form>
            </div>
        </div>
        <p class="text-sm text-nexatext mt-3 whitespace-pre-line">{{ $comment->body }}</p>
    </div>
    @empty
    <div class="card text-center py-10 text-muted">No comments here.</div>
    @endforelse
</div>

<div class="mt-4">{{ $comments->withQueryString()->links() }}</div>

@endsection
