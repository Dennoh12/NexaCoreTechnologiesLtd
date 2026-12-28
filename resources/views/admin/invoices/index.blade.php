@extends('layouts.admin')
@section('title', 'Invoices')
@section('page-title', 'Invoices')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-muted">{{ $invoices->total() }} total invoices</p>
    <a href="{{ route('admin.invoices.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        New Invoice
    </a>
</div>

{{-- Summary Stats --}}
<div class="grid grid-cols-4 gap-4 mb-6">
    <div class="stat-card">
        <div><p class="text-xl font-bold text-dark">KES {{ number_format($stats['total'], 0) }}</p><p class="text-xs text-muted">Total Invoiced</p></div>
    </div>
    <div class="stat-card">
        <div><p class="text-xl font-bold text-green-600">KES {{ number_format($stats['paid'], 0) }}</p><p class="text-xs text-muted">Paid</p></div>
    </div>
    <div class="stat-card">
        <div><p class="text-xl font-bold text-yellow-600">KES {{ number_format($stats['pending'], 0) }}</p><p class="text-xs text-muted">Pending</p></div>
    </div>
    <div class="stat-card">
        <div><p class="text-xl font-bold text-red-600">KES {{ number_format($stats['overdue'], 0) }}</p><p class="text-xs text-muted">Overdue</p></div>
    </div>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search invoice number or client..." class="input flex-1 min-w-48">
        <select name="status" class="input w-36">
            <option value="">All</option>
            @foreach(['unpaid','paid','overdue','cancelled'] as $s)
            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary">Filter</button>
        @if(request()->hasAny(['search','status']))
        <a href="{{ route('admin.invoices.index') }}" class="btn-secondary">Clear</a>
        @endif
    </form>
</div>

<div class="card">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="table-th">Invoice #</th>
                    <th class="table-th">Client</th>
                    <th class="table-th">Project</th>
                    <th class="table-th">Amount</th>
                    <th class="table-th">Status</th>
                    <th class="table-th">Due Date</th>
                    <th class="table-th">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($invoices as $invoice)
                <tr class="hover:bg-slate-50/50">
                    <td class="table-td font-medium text-sm">{{ $invoice->invoice_number }}</td>
                    <td class="table-td">
                        <a href="{{ route('admin.clients.show', $invoice->client) }}" class="text-sm text-primary hover:underline">{{ $invoice->client->name }}</a>
                    </td>
                    <td class="table-td text-sm text-muted">{{ $invoice->project?->title ?? 'N/A' }}</td>
                    <td class="table-td font-medium text-sm">KES {{ number_format($invoice->total, 0) }}</td>
                    <td class="table-td">{!! $invoice->status_badge !!}</td>
                    <td class="table-td text-xs text-muted {{ $invoice->status === 'overdue' ? 'text-red-500 font-medium' : '' }}">
                        {{ $invoice->due_date ? $invoice->due_date->format('d M Y') : 'N/A' }}
                    </td>
                    <td class="table-td">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.invoices.show', $invoice) }}" class="text-primary text-xs font-medium">View</a>
                            <a href="{{ route('admin.invoices.edit', $invoice) }}" class="text-muted hover:text-dark text-xs">Edit</a>
                            <a href="{{ route('admin.invoices.pdf', $invoice) }}" target="_blank" class="text-muted hover:text-dark text-xs">PDF</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="table-td text-center py-10 text-muted">No invoices found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $invoices->withQueryString()->links() }}</div>
</div>

@endsection
