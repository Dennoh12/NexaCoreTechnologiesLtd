@extends('layouts.admin')
@section('title', 'Edit Project')
@section('page-title', 'Edit Project')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.projects.show', $project) }}" class="text-sm text-muted hover:text-primary flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Project
    </a>
</div>

<div class="max-w-3xl">
    <div class="card">
        <h3 class="font-semibold text-dark mb-5">Edit Project</h3>
        <form method="POST" action="{{ route('admin.projects.update', $project) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="label">Project Title</label>
                <input type="text" name="title" value="{{ old('title', $project->title) }}" required class="input @error('title') border-red-500 @enderror">
                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Client</label>
                    <select name="client_id" required class="input">
                        @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ old('client_id', $project->client_id) == $client->id ? 'selected' : '' }}>
                            {{ $client->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Service Type</label>
                    <select name="service_type" class="input">
                        <option value="">Select service...</option>
                        @foreach($services as $service)
                        <option value="{{ $service->title }}" {{ old('service_type', $project->service_type) === $service->title ? 'selected' : '' }}>{{ $service->title }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="label">Description</label>
                <textarea name="description" rows="4" class="input resize-none">{{ old('description', $project->description) }}</textarea>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="label">Status</label>
                    <select name="status" class="input">
                        @foreach(['pending','in_progress','review','completed','on_hold','cancelled'] as $s)
                        <option value="{{ $s }}" {{ old('status', $project->status) === $s ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label">Progress (%)</label>
                    <input type="number" name="progress" value="{{ old('progress', $project->progress) }}" min="0" max="100" class="input">
                </div>
                <div>
                    <label class="label">Budget (KES)</label>
                    <input type="number" name="budget" value="{{ old('budget', $project->budget) }}" step="0.01" class="input">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="label">Start Date</label>
                    <input type="date" name="start_date" value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}" class="input">
                </div>
                <div>
                    <label class="label">Deadline</label>
                    <input type="date" name="deadline" value="{{ old('deadline', $project->deadline?->format('Y-m-d')) }}" class="input">
                </div>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">Save Changes</button>
                <a href="{{ route('admin.projects.show', $project) }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
