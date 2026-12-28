@extends('layouts.admin')
@section('title', 'Edit Team Member')
@section('page-title', 'Edit Team Member')

@section('content')

<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('admin.team.index') }}" class="text-sm text-muted hover:text-primary flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Team
    </a>
    <a href="{{ route('team.show', $team) }}" target="_blank" class="btn-secondary">View profile page</a>
</div>

<form method="POST" action="{{ route('admin.team.update', $team) }}" enctype="multipart/form-data" class="max-w-3xl space-y-6">
    @csrf @method('PUT')
    @include('admin.team._form')
    <div class="flex gap-3">
        <button type="submit" class="btn-primary">Save Changes</button>
        <a href="{{ route('admin.team.index') }}" class="btn-secondary">Cancel</a>
    </div>
</form>

@endsection
