@extends('layouts.admin')
@section('title', 'Edit Team Member')
@section('page-title', 'Edit Team Member')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.team.index') }}" class="text-sm text-muted hover:text-primary flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Team
    </a>
</div>

<div class="max-w-2xl">
    <div class="card">
        <h3 class="font-semibold text-dark mb-5">Edit {{ $team->name }}</h3>
        <form method="POST" action="{{ route('admin.team.update', $team) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $team->name) }}" required class="input">
                </div>
                <div>
                    <label class="label">Role / Position</label>
                    <input type="text" name="role" value="{{ old('role', $team->role) }}" required class="input">
                </div>
            </div>
            <div>
                <label class="label">Bio</label>
                <textarea name="bio" rows="3" class="input resize-none">{{ old('bio', $team->bio) }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">LinkedIn URL</label>
                    <input type="url" name="linkedin" value="{{ old('linkedin', $team->social_links['linkedin'] ?? '') }}" class="input">
                </div>
                <div>
                    <label class="label">Twitter URL</label>
                    <input type="url" name="twitter" value="{{ old('twitter', $team->social_links['twitter'] ?? '') }}" class="input">
                </div>
            </div>
            <div>
                <label class="label">GitHub URL</label>
                <input type="url" name="github" value="{{ old('github', $team->social_links['github'] ?? '') }}" class="input">
            </div>
            @if($team->photo)
            <div>
                <p class="label">Current Photo</p>
                <img src="{{ $team->photo_url }}" class="w-20 h-20 rounded-full object-cover">
            </div>
            @endif
            <div>
                <label class="label">{{ $team->photo ? 'Replace Photo' : 'Photo' }}</label>
                <input type="file" name="photo" accept="image/*" class="input">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Save Changes</button>
                <a href="{{ route('admin.team.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
