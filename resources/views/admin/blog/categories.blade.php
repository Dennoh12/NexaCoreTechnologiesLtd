@extends('layouts.admin')
@section('title', 'Blog Categories')
@section('page-title', 'Blog Categories')

@section('content')

<div class="grid lg:grid-cols-2 gap-6 max-w-3xl">
    {{-- Add Category --}}
    <div class="card">
        <h3 class="font-semibold text-dark mb-4">Add Category</h3>
        <form method="POST" action="{{ route('admin.blog-categories.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="label">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="input @error('name') border-red-500 @enderror">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Description (optional)</label>
                <textarea name="description" rows="2" class="input resize-none">{{ old('description') }}</textarea>
            </div>
            <button type="submit" class="btn-primary">Add Category</button>
        </form>
    </div>

    {{-- Categories List --}}
    <div class="card">
        <h3 class="font-semibold text-dark mb-4">All Categories ({{ $categories->count() }})</h3>
        @if($categories->count() > 0)
        <div class="space-y-2">
            @foreach($categories as $cat)
            <div class="flex items-center justify-between p-3 rounded-lg border border-slate-100 hover:bg-slate-50">
                <div>
                    <p class="font-medium text-dark text-sm">{{ $cat->name }}</p>
                    <p class="text-xs text-muted">{{ $cat->posts_count }} post{{ $cat->posts_count !== 1 ? 's' : '' }}</p>
                </div>
                <form method="POST" action="{{ route('admin.blog-categories.destroy', $cat) }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-muted hover:text-red-500 text-xs" data-confirm="Delete this category?">Delete</button>
                </form>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-sm text-muted text-center py-6">No categories yet.</p>
        @endif
    </div>
</div>

@endsection
