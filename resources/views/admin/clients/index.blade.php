@extends('layouts.admin')
@section('title', 'Clients')
@section('page-title', 'Clients')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-sm text-muted">{{ $clients->total() }} total clients</p>
    </div>
    <a href="{{ route('admin.clients.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Add Client
    </a>
</div>

{{-- Search --}}
<div class="card mb-4">
    <form method="GET" class="flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email or company..." class="input flex-1">
        <button type="submit" class="btn-primary">Search</button>
        @if(request('search'))
        <a href="{{ route('admin.clients.index') }}" class="btn-secondary">Clear</a>
        @endif
    </form>
</div>

<div class="card">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="table-th">Client</th>
                    <th class="table-th">Company</th>
                    <th class="table-th">Phone</th>
                    <th class="table-th">Projects</th>
                    <th class="table-th">Status</th>
                    <th class="table-th">Joined</th>
                    <th class="table-th">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($clients as $client)
                <tr class="hover:bg-slate-50/50">
                    <td class="table-td">
                        <div class="flex items-center gap-3">
                            <img src="{{ $client->profile_photo_url }}" alt="{{ $client->name }}" class="w-9 h-9 rounded-full object-cover">
                            <div>
                                <p class="font-medium text-dark text-sm">{{ $client->name }}</p>
                                <p class="text-xs text-muted">{{ $client->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="table-td text-sm">{{ $client->company_name ?? 'N/A' }}</td>
                    <td class="table-td text-sm">{{ $client->phone ?? 'N/A' }}</td>
                    <td class="table-td">
                        <span class="badge-blue">{{ $client->projects_count }} project{{ $client->projects_count !== 1 ? 's' : '' }}</span>
                    </td>
                    <td class="table-td">
                        @if($client->is_active)
                        <span class="badge-green">Active</span>
                        @else
                        <span class="badge-red">Inactive</span>
                        @endif
                    </td>
                    <td class="table-td text-xs text-muted">{{ $client->created_at->format('d M Y') }}</td>
                    <td class="table-td">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.clients.show', $client) }}" class="text-primary hover:text-accent text-xs font-medium">View</a>
                            <a href="{{ route('admin.clients.edit', $client) }}" class="text-muted hover:text-dark text-xs">Edit</a>
                            <form method="POST" action="{{ route('admin.clients.toggleActive', $client) }}" class="inline">
                                @csrf @method('PUT')
                                <button type="submit" class="text-xs {{ $client->is_active ? 'text-red-500 hover:text-red-700' : 'text-green-600 hover:text-green-800' }}">
                                    {{ $client->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="table-td text-center py-10 text-muted">No clients found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $clients->withQueryString()->links() }}</div>
</div>

@endsection
