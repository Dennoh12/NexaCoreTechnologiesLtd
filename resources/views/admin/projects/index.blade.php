@extends('layouts.admin')
@section('title', 'Projects')
@section('page-title', 'Projects')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-muted">{{ $projects->total() }} total projects</p>
    <a href="{{ route('admin.projects.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        New Project
    </a>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search projects..." class="input flex-1 min-w-48">
        <select name="status" class="input w-44">
            <option value="">All Statuses</option>
            @foreach(['pending','in_progress','review','completed','on_hold','cancelled'] as $s)
            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary">Filter</button>
        @if(request()->hasAny(['search','status']))
        <a href="{{ route('admin.projects.index') }}" class="btn-secondary">Clear</a>
        @endif
    </form>
</div>

<div class="card">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="table-th">Project</th>
                    <th class="table-th">Client</th>
                    <th class="table-th">Service</th>
                    <th class="table-th">Status</th>
                    <th class="table-th">Progress</th>
                    <th class="table-th">Deadline</th>
                    <th class="table-th">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($projects as $project)
                <tr class="hover:bg-slate-50/50">
                    <td class="table-td">
                        <p class="font-medium text-dark text-sm">{{ $project->title }}</p>
                        <p class="text-xs text-muted truncate max-w-xs">{{ Str::limit($project->description, 60) }}</p>
                    </td>
                    <td class="table-td">
                        <a href="{{ route('admin.clients.show', $project->client) }}" class="text-sm text-primary hover:underline">{{ $project->client->name }}</a>
                    </td>
                    <td class="table-td text-sm text-muted">{{ $project->service_type }}</td>
                    <td class="table-td">{!! $project->status_badge !!}</td>
                    <td class="table-td">
                        <div class="flex items-center gap-2">
                            <div class="progress-bar w-20"><div class="progress-fill" style="width:{{ $project->progress }}%"></div></div>
                            <span class="text-xs text-muted">{{ $project->progress }}%</span>
                        </div>
                    </td>
                    <td class="table-td text-xs text-muted">
                        {{ $project->deadline ? $project->deadline->format('d M Y') : 'N/A' }}
                    </td>
                    <td class="table-td">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.projects.show', $project) }}" class="text-primary text-xs font-medium">View</a>
                            <a href="{{ route('admin.projects.edit', $project) }}" class="text-muted hover:text-dark text-xs">Edit</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="table-td text-center py-10 text-muted">No projects found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $projects->withQueryString()->links() }}</div>
</div>

@endsection
