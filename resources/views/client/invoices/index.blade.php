@extends('layouts.client')
@section('title', 'Invoices')
@section('page-title', 'Invoices')

@section('content')

<div class="card">
    <h3 class="font-semibold text-dark mb-5">Your Invoices</h3>
    @if($invoices->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="table-th">Invoice #</th>
                    <th class="table-th hidden md:table-cell">Project</th>
                    <th class="table-th">Amount (KES)</th>
                    <th class="table-th">Status</th>
                    <th class="table-th hidden sm:table-cell">Due Date</th>
                    <th class="table-th text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($invoices as $invoice)
                <tr class="hover:bg-slate-50/50">
                    <td class="table-td font-medium">{{ $invoice->invoice_number }}</td>
                    <td class="table-td hidden md:table-cell text-sm text-muted">{{ $invoice->project?->title ?? '—' }}</td>
                    <td class="table-td font-semibold">{{ number_format($invoice->total_amount, 2) }}</td>
                    <td class="table-td">{!! $invoice->status_badge !!}</td>
                    <td class="table-td hidden sm:table-cell text-sm {{ $invoice->due_date->isPast() && $invoice->status === 'unpaid' ? 'text-red-600 font-medium' : '' }}">
                        {{ $invoice->due_date->format('d/m/Y') }}
                    </td>
                    <td class="table-td text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('client.invoices.show', $invoice) }}" class="text-xs text-primary hover:underline font-medium">View</a>
                            <a href="{{ route('client.invoices.pdf', $invoice) }}" class="text-xs text-muted hover:text-primary" title="Download PDF">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $invoices->links() }}</div>
    @else
    <div class="text-center py-12">
        <svg class="w-14 h-14 text-muted/30 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <p class="text-muted text-sm">No invoices yet.</p>
    </div>
    @endif
</div>

@endsection
