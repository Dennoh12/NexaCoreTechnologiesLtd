@extends('layouts.admin')
@section('title', 'Add Service')
@section('page-title', 'Add Service')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.services.index') }}" class="text-sm text-muted hover:text-primary flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Services
    </a>
</div>

<div class="max-w-2xl">
    <div class="card">
        <h3 class="font-semibold text-dark mb-5">New Service</h3>
        <form method="POST" action="{{ route('admin.services.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="label">Service Title</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="input @error('title') border-red-500 @enderror">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Icon (emoji or symbol)</label>
                <input type="text" name="icon" value="{{ old('icon') }}" required class="input" placeholder="💻 or ⚙️">
                @error('icon') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Short Description (max 300 chars)</label>
                <textarea name="short_description" rows="2" required class="input resize-none @error('short_description') border-red-500 @enderror" maxlength="300">{{ old('short_description') }}</textarea>
                @error('short_description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Full Description</label>
                <textarea name="description" rows="5" required class="input resize-none @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label">Key Features (one per line)</label>
                <textarea name="features" rows="4" class="input resize-none" placeholder="Custom design&#10;Mobile responsive&#10;SEO optimized">{{ old('features') }}</textarea>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }} class="rounded border-slate-300 text-primary">
                <label for="is_active" class="text-sm text-nexatext">Active (visible on website)</label>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Add Service</button>
                <a href="{{ route('admin.services.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
