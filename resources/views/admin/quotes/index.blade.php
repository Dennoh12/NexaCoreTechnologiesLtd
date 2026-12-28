@extends('layouts.admin')
@section('title', 'Quote Requests')
@section('page-title', 'Quote Requests')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-muted">{{ $quotes->total() }} total quote requests</p>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email..." class="input flex-1 min-w-48">
        <select name="status" class="input w-44">
            <option value="">All Statuses</option>
            @foreach(['new','reviewed','converted','rejected'] as $s)
            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary">Filter</button>
        @if(request()->hasAny(['search','status']))
        <a href="{{ route('admin.quotes.index') }}" class="btn-secondary">Clear</a>
        @endif
    </form>
</div>

<div class="card">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="table-th">Name</th>
                    <th class="table-th">Email</th>
                    <th class="table-th">Services</th>
                    <th class="table-th">Budget</th>
                    <th class="table-th">Status</th>
                    <th class="table-th">Date</th>
                    <th class="table-th">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($quotes as $quote)
                <tr class="hover:bg-slate-50/50 {{ $quote->status === 'new' ? 'font-medium' : '' }}">
                    <td class="table-td">
                        <p class="font-medium text-dark text-sm">{{ $quote->name }}</p>
                        @if($quote->company_name)
                        <p class="text-xs text-muted">{{ $quote->company_name }}</p>
                        @endif
                    </td>
                    <td class="table-td text-sm">{{ $quote->email }}</td>
                    <td class="table-td text-xs text-muted max-w-xs">
                        {{ implode(', ', array_slice($quote->services, 0, 3)) }}{{ count($quote->services) > 3 ? '...' : '' }}
                    </td>
                    <td class="table-td text-sm">{{ $quote->budget ?? 'N/A' }}</td>
                    <td class="table-td">{!! $quote->status_badge !!}</td>
                    <td class="table-td text-xs text-muted">{{ $quote->created_at->format('d M Y') }}</td>
                    <td class="table-td">
                        <a href="{{ route('admin.quotes.show', $quote) }}" class="text-primary text-xs font-medium hover:underline">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="table-td text-center py-10 text-muted">No quotes found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $quotes->withQueryString()->links() }}</div>
</div>

@endsection
