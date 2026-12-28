@extends('layouts.client')
@section('title', 'Invoices')
@section('page-title', 'Invoices')

@section('content')

<div class="page-header">
    <div>
        <h2>Invoices</h2>
        <p>View, download and pay your invoices securely with M-Pesa.</p>
    </div>
</div>

<div class="card">
    @if($invoices->count() > 0)
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th class="table-th">Invoice</th>
                    <th class="table-th hidden md:table-cell">Project</th>
                    <th class="table-th hidden sm:table-cell">Due date</th>
                    <th class="table-th text-right">Amount</th>
                    <th class="table-th hidden sm:table-cell">Status</th>
                    <th class="table-th"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($invoices as $invoice)
                @php $late = $invoice->due_date->isPast() && $invoice->status !== 'paid'; @endphp
                <tr class="table-row">
                    <td class="table-td">
                        <a href="{{ route('client.invoices.show', $invoice) }}" class="font-semibold text-dark hover:text-primary whitespace-nowrap">{{ $invoice->invoice_number }}</a>
                        <div class="mt-1 sm:hidden">{!! $invoice->status_badge !!}</div>
                    </td>
                    <td class="table-td hidden md:table-cell text-muted">{{ \Illuminate\Support\Str::limit($invoice->project?->title ?? 'N/A', 32) }}</td>
                    <td class="table-td hidden sm:table-cell whitespace-nowrap {{ $late ? 'text-red-600 font-medium' : 'text-muted' }}">{{ $invoice->due_date->format('M j, Y') }}</td>
                    <td class="table-td text-right font-semibold text-dark whitespace-nowrap">
                        <span class="text-xs font-medium text-muted">KES</span> {{ number_format($invoice->total, 2) }}
                    </td>
                    <td class="table-td hidden sm:table-cell">{!! $invoice->status_badge !!}</td>
                    <td class="table-td text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1">
                            @if($invoice->status !== 'paid')
                            <a href="{{ route('client.invoices.show', $invoice) }}" class="btn-success btn-sm hidden lg:inline-flex">Pay now</a>
                            @endif
                            <a href="{{ route('client.invoices.show', $invoice) }}" class="btn-icon hover:text-primary lg:hidden" title="View">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                            </a>
                            <a href="{{ route('client.invoices.pdf', $invoice) }}" class="btn-icon hover:text-primary hidden sm:inline-flex" title="Download PDF">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-5">{{ $invoices->links() }}</div>
    @else
    <div class="empty-state">
        <div class="empty-state-icon">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185z"/></svg>
        </div>
        <p class="font-medium text-dark">No invoices yet</p>
        <p class="mt-1 text-sm text-muted">Invoices for your projects will appear here.</p>
    </div>
    @endif
</div>

@endsection
