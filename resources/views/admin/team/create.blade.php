@extends('layouts.admin')
@section('title', 'Add Team Member')
@section('page-title', 'Add Team Member')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.team.index') }}" class="text-sm text-muted hover:text-primary flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Team
    </a>
</div>

<div class="max-w-2xl">
    <div class="card">
        <h3 class="font-semibold text-dark mb-5">New Team Member</h3>
        <form method="POST" action="{{ route('admin.team.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="input @error('name') border-red-500 @enderror">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="label">Role / Position</label>
                    <input type="text" name="role" value="{{ old('role') }}" required class="input @error('role') border-red-500 @enderror" placeholder="e.g. Lead Developer">
                    @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label class="label">Bio</label>
                <textarea name="bio" rows="3" class="input resize-none" placeholder="Short bio...">{{ old('bio') }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">LinkedIn URL</label>
                    <input type="url" name="linkedin" value="{{ old('linkedin') }}" class="input" placeholder="https://linkedin.com/in/...">
                </div>
                <div>
                    <label class="label">Twitter URL</label>
                    <input type="url" name="twitter" value="{{ old('twitter') }}" class="input" placeholder="https://twitter.com/...">
                </div>
            </div>
            <div>
                <label class="label">GitHub URL</label>
                <input type="url" name="github" value="{{ old('github') }}" class="input" placeholder="https://github.com/...">
            </div>
            <div>
                <label class="label">Photo</label>
                <input type="file" name="photo" accept="image/*" class="input">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Add Member</button>
                <a href="{{ route('admin.team.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
