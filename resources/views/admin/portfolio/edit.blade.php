@extends('layouts.admin')
@section('title', 'Edit Portfolio Item')
@section('page-title', 'Edit Portfolio Item')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.portfolio.index') }}" class="text-sm text-muted hover:text-primary flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Portfolio
    </a>
</div>

<div class="max-w-2xl">
    <div class="card">
        <h3 class="font-semibold text-dark mb-5">Edit Portfolio Item</h3>
        <form method="POST" action="{{ route('admin.portfolio.update', $portfolio) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="label">Title</label>
                <input type="text" name="title" value="{{ old('title', $portfolio->title) }}" required class="input">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Category</label>
                    <input type="text" name="category" value="{{ old('category', $portfolio->category) }}" required class="input">
                </div>
                <div>
                    <label class="label">Client Name</label>
                    <input type="text" name="client_name" value="{{ old('client_name', $portfolio->client_name) }}" class="input">
                </div>
            </div>
            <div>
                <label class="label">Description</label>
                <textarea name="description" rows="4" required class="input resize-none">{{ old('description', $portfolio->description) }}</textarea>
            </div>
            <div>
                <label class="label">Technologies</label>
                <input type="text" name="technologies" value="{{ old('technologies', is_array($portfolio->technologies) ? implode(', ', $portfolio->technologies) : $portfolio->technologies) }}" class="input">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Live URL</label>
                    <input type="url" name="live_url" value="{{ old('live_url', $portfolio->live_url) }}" class="input">
                </div>
                <div>
                    <label class="label">Completion Date</label>
                    <input type="date" name="completion_date" value="{{ old('completion_date', $portfolio->completion_date?->format('Y-m-d')) }}" class="input">
                </div>
            </div>
            @if($portfolio->thumbnail)
            <div>
                <p class="label">Current Image</p>
                <img src="{{ $portfolio->thumbnail_url }}" class="h-32 rounded-lg object-cover">
            </div>
            @endif
            <div>
                <label class="label">{{ $portfolio->thumbnail ? 'Replace Image' : 'Thumbnail' }}</label>
                <input type="file" name="thumbnail" accept="image/*" class="input">
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $portfolio->is_featured) ? 'checked' : '' }} class="rounded border-slate-300 text-primary">
                <label for="is_featured" class="text-sm text-nexatext">Featured item</label>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Save Changes</button>
                <a href="{{ route('admin.portfolio.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
