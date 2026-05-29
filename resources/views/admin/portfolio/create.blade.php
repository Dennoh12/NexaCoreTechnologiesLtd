@extends('layouts.admin')
@section('title', 'Add Portfolio Item')
@section('page-title', 'Add Portfolio Item')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.portfolio.index') }}" class="text-sm text-muted hover:text-primary flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Portfolio
    </a>
</div>

<div class="max-w-2xl">
    <div class="card">
        <h3 class="font-semibold text-dark mb-5">New Portfolio Item</h3>
        <form method="POST" action="{{ route('admin.portfolio.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="label">Title</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="input @error('title') border-red-500 @enderror">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Category</label>
                    <input type="text" name="category" value="{{ old('category') }}" required class="input" placeholder="e.g. Web Development">
                    @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Client Name</label>
                    <input type="text" name="client_name" value="{{ old('client_name') }}" class="input">
                </div>
            </div>
            <div>
                <label class="label">Description</label>
                <textarea name="description" rows="4" required class="input resize-none">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Technologies Used (comma separated)</label>
                <input type="text" name="technologies" value="{{ old('technologies') }}" class="input" placeholder="Laravel, React, MySQL">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Live URL (optional)</label>
                    <input type="url" name="live_url" value="{{ old('live_url') }}" class="input" placeholder="https://...">
                </div>
                <div>
                    <label class="label">Completion Date</label>
                    <input type="date" name="completion_date" value="{{ old('completion_date') }}" class="input">
                </div>
            </div>
            <div>
                <label class="label">Thumbnail Image</label>
                <input type="file" name="thumbnail" accept="image/*" class="input">
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="rounded border-slate-300 text-primary">
                <label for="is_featured" class="text-sm text-nexatext">Featured item (shown on homepage)</label>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Add Item</button>
                <a href="{{ route('admin.portfolio.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
