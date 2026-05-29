@extends('layouts.admin')
@section('title', 'Services')
@section('page-title', 'Services')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-muted">{{ $services->count() }} services</p>
    <a href="{{ route('admin.services.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Add Service
    </a>
</div>

<div class="card">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="table-th">Service</th>
                    <th class="table-th">Description</th>
                    <th class="table-th">Status</th>
                    <th class="table-th">Order</th>
                    <th class="table-th">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($services as $service)
                <tr class="hover:bg-slate-50/50">
                    <td class="table-td">
                        <div class="flex items-center gap-3">
                            @if($service->icon)
                            <div class="w-9 h-9 bg-primary/10 rounded-lg flex items-center justify-center text-lg">{{ $service->icon }}</div>
                            @endif
                            <p class="font-medium text-dark text-sm">{{ $service->title }}</p>
                        </div>
                    </td>
                    <td class="table-td text-sm text-muted max-w-xs">{{ Str::limit($service->short_description, 70) }}</td>
                    <td class="table-td">
                        @if($service->is_active)
                        <span class="badge-green">Active</span>
                        @else
                        <span class="badge-red">Inactive</span>
                        @endif
                    </td>
                    <td class="table-td text-sm text-muted">{{ $service->order }}</td>
                    <td class="table-td">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.services.edit', $service) }}" class="text-primary text-xs font-medium">Edit</a>
                            <form method="POST" action="{{ route('admin.services.toggle', $service) }}" class="inline">
                                @csrf @method('PUT')
                                <button type="submit" class="text-xs text-muted hover:text-dark">{{ $service->is_active ? 'Disable' : 'Enable' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-red-500 hover:text-red-700" data-confirm="Delete this service?">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="table-td text-center py-10 text-muted">No services yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
