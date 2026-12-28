@extends('layouts.admin')
@section('title', 'Team')
@section('page-title', 'Team Members')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-muted">{{ $members->count() }} team members</p>
    <a href="{{ route('admin.team.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Add Member
    </a>
</div>

<div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
    @forelse($members as $member)
    <div class="card text-center">
        <img src="{{ $member->photo_url }}" alt="{{ $member->name }}" class="w-20 h-20 rounded-full object-cover mx-auto mb-3">
        <p class="font-semibold text-dark">{{ $member->name }}</p>
        <p class="text-sm text-primary">{{ $member->role }}</p>
        <div class="flex items-center justify-center gap-3 mt-3">
            <a href="{{ route('admin.team.edit', $member) }}" class="text-primary text-xs font-medium hover:underline">Edit</a>
            <a href="{{ route('team.show', $member) }}" target="_blank" class="text-xs text-muted hover:text-primary">View page</a>
            <form method="POST" action="{{ route('admin.team.destroy', $member) }}" class="inline">
                @csrf @method('DELETE')
                <button type="submit" class="text-xs text-red-500 hover:text-red-700" data-confirm="Remove this team member?">Remove</button>
            </form>
        </div>
    </div>
    @empty
    <div class="col-span-full card text-center py-12">
        <p class="text-muted">No team members yet.</p>
        <a href="{{ route('admin.team.create') }}" class="btn-primary mt-4">Add First Member</a>
    </div>
    @endforelse
</div>

@endsection
