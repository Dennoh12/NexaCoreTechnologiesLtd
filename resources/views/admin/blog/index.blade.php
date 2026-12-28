@extends('layouts.admin')
@section('title', 'Blog Posts')
@section('page-title', 'Blog Posts')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-muted">{{ $posts->total() }} posts</p>
    <div class="flex gap-2">
        <a href="{{ route('admin.blog-categories.index') }}" class="btn-secondary">Categories</a>
        <a href="{{ route('admin.blog.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Post
        </a>
    </div>
</div>

<div class="card">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="table-th">Title</th>
                    <th class="table-th">Category</th>
                    <th class="table-th">Status</th>
                    <th class="table-th">Published</th>
                    <th class="table-th">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($posts as $post)
                <tr class="hover:bg-slate-50/50">
                    <td class="table-td">
                        <p class="font-medium text-dark text-sm">{{ $post->title }}</p>
                        <p class="text-xs text-muted">{{ Str::limit($post->excerpt, 60) }}</p>
                    </td>
                    <td class="table-td text-sm text-muted">{{ $post->category?->name ?? 'N/A' }}</td>
                    <td class="table-td">
                        @if($post->status === 'published')
                        <span class="badge-green">Published</span>
                        @else
                        <span class="badge-yellow">Draft</span>
                        @endif
                    </td>
                    <td class="table-td text-xs text-muted">{{ $post->published_at ? $post->published_at->format('d M Y') : 'N/A' }}</td>
                    <td class="table-td">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.blog.edit', $post) }}" class="text-primary text-xs font-medium">Edit</a>
                            <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-red-500 hover:text-red-700" data-confirm="Delete this post?">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="table-td text-center py-10 text-muted">No posts yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $posts->links() }}</div>
</div>

@endsection
