@extends('layouts.admin')
@section('title', 'Edit Service')
@section('page-title', 'Edit Service')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.services.index') }}" class="text-sm text-muted hover:text-primary flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Services
    </a>
</div>

<div class="max-w-2xl">
    <div class="card">
        <h3 class="font-semibold text-dark mb-5">Edit Service</h3>
        <form method="POST" action="{{ route('admin.services.update', $service) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="label">Service Title</label>
                <input type="text" name="title" value="{{ old('title', $service->title) }}" required class="input">
            </div>
            <div>
                <label class="label">Icon</label>
                <input type="text" name="icon" value="{{ old('icon', $service->icon) }}" required class="input">
            </div>
            <div>
                <label class="label">Short Description</label>
                <textarea name="short_description" rows="2" required class="input resize-none" maxlength="300">{{ old('short_description', $service->short_description) }}</textarea>
            </div>
            <div>
                <label class="label">Full Description</label>
                <textarea name="description" rows="5" required class="input resize-none">{{ old('description', $service->description) }}</textarea>
            </div>
            <div>
                <label class="label">Features (one per line)</label>
                <textarea name="features" rows="4" class="input resize-none">{{ old('features', is_array($service->features) ? implode("\n", $service->features) : $service->features) }}</textarea>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-primary">
                <label for="is_active" class="text-sm text-nexatext">Active</label>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Save Changes</button>
                <a href="{{ route('admin.services.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
