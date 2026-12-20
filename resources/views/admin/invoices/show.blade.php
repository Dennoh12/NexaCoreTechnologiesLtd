@extends('layouts.admin')
@section('title', $invoice->invoice_number)
@section('page-title', 'Invoice')

@section('content')

<div class="mb-6 flex items-center justify-between">
    <a href="{{ route('admin.invoices.index') }}" class="text-sm text-muted hover:text-primary flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Invoices
    </a>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.invoices.pdf', $invoice) }}" target="_blank" class="btn-secondary btn-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Download PDF
        </a>
        <a href="{{ route('admin.invoices.edit', $invoice) }}" class="btn-secondary btn-sm">Edit</a>
        <form method="POST" action="{{ route('admin.invoices.send', $invoice) }}">
            @csrf
            <button type="submit" class="btn-secondary btn-sm" data-confirm="Email this invoice to {{ $invoice->client->email }}?">Send to Client</button>
        </form>
        @if($invoice->status !== 'paid')
        <form method="POST" action="{{ route('admin.invoices.markPaid', $invoice) }}">
            @csrf @method('PUT')
            <button type="submit" class="btn-primary btn-sm">Mark as Paid</button>
        </form>
        @endif
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="card">
            {{-- Invoice Header --}}
            <div class="flex items-start justify-between mb-8">
                <div>
                    <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center mb-3">
                        <span class="text-white font-bold text-xl">N</span>
                    </div>
                    <p class="font-bold text-dark text-lg">NexaCore Technologies Ltd</p>
                    <p class="text-sm text-muted">Nairobi, Kenya</p>
                    <p class="text-sm text-muted">info@nexacoretech.co.ke</p>
                </div>
                <div class="text-right">
                    <p class="text-2xl font-bold text-primary">INVOICE</p>
                    <p class="text-dark font-semibold mt-1">{{ $invoice->invoice_number }}</p>
                    <div class="mt-2">{!! $invoice->status_badge !!}</div>
                </div>
            </div>

            {{-- Bill To --}}
            <div class="grid grid-cols-2 gap-8 mb-8">
                <div>
                    <p class="text-xs text-muted uppercase tracking-wide mb-2">Bill To</p>
                    <p class="font-semibold text-dark">{{ $invoice->client->name }}</p>
                    @if($invoice->client->company_name)
                    <p class="text-sm text-muted">{{ $invoice->client->company_name }}</p>
                    @endif
                    <p class="text-sm text-muted">{{ $invoice->client->email }}</p>
                    @if($invoice->client->phone)
                    <p class="text-sm text-muted">{{ $invoice->client->phone }}</p>
                    @endif
                </div>
                <div>
                    <p class="text-xs text-muted uppercase tracking-wide mb-2">Invoice Details</p>
                    <div class="space-y-1 text-sm">
                        <div class="flex justify-between gap-4"><span class="text-muted">Issue Date</span><span class="text-dark">{{ $invoice->issue_date->format('d M Y') }}</span></div>
                        <div class="flex justify-between gap-4"><span class="text-muted">Due Date</span><span class="text-dark">{{ $invoice->due_date ? $invoice->due_date->format('d M Y') : '—' }}</span></div>
                        @if($invoice->project)
                        <div class="flex justify-between gap-4"><span class="text-muted">Project</span><span class="text-dark">{{ $invoice->project->title }}</span></div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Line Items --}}
            <table class="w-full mb-6">
                <thead>
                    <tr class="bg-slate-50 rounded-lg">
                        <th class="text-left text-xs text-muted uppercase px-3 py-2">Description</th>
                        <th class="text-right text-xs text-muted uppercase px-3 py-2">Qty</th>
                        <th class="text-right text-xs text-muted uppercase px-3 py-2">Unit Price</th>
                        <th class="text-right text-xs text-muted uppercase px-3 py-2">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($invoice->items as $item)
                    <tr>
                        <td class="px-3 py-3 text-sm text-nexatext">{{ $item['description'] }}</td>
                        <td class="px-3 py-3 text-sm text-right text-muted">{{ $item['quantity'] }}</td>
                        <td class="px-3 py-3 text-sm text-right text-muted">KES {{ number_format($item['unit_price'], 0) }}</td>
                        <td class="px-3 py-3 text-sm text-right font-medium text-dark">KES {{ number_format($item['quantity'] * $item['unit_price'], 0) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Totals --}}
            <div class="flex justify-end">
                <div class="w-64 space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-muted">Subtotal</span>
                        <span class="text-dark">KES {{ number_format($invoice->subtotal, 0) }}</span>
                    </div>
                    @if($invoice->tax_rate > 0)
                    <div class="flex justify-between text-sm">
                        <span class="text-muted">Tax ({{ $invoice->tax_rate }}%)</span>
                        <span class="text-dark">KES {{ number_format($invoice->total - $invoice->subtotal, 0) }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between font-bold text-dark text-base border-t border-slate-100 pt-2">
                        <span>Total</span>
                        <span class="text-primary">KES {{ number_format($invoice->total, 0) }}</span>
                    </div>
                </div>
            </div>

            @if($invoice->notes)
            <div class="mt-6 p-4 bg-slate-50 rounded-lg">
                <p class="text-xs text-muted uppercase tracking-wide mb-1">Notes</p>
                <p class="text-sm text-nexatext">{{ $invoice->notes }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="space-y-6">
        <div class="card">
            <h3 class="font-semibold text-dark mb-4">Payment Status</h3>
            <div class="text-center py-4">
                <p class="text-3xl font-bold text-dark">KES {{ number_format($invoice->total, 0) }}</p>
                <div class="mt-2">{!! $invoice->status_badge !!}</div>
                @if($invoice->paid_at)
                <p class="text-xs text-muted mt-2">Paid on {{ $invoice->paid_at->format('d M Y') }}</p>
                @elseif($invoice->due_date)
                <p class="text-xs text-muted mt-2">Due {{ $invoice->due_date->diffForHumans() }}</p>
                @endif
            </div>
        </div>
        <div class="card">
            <h3 class="font-semibold text-dark mb-3">Client</h3>
            <div class="flex items-center gap-3">
                <img src="{{ $invoice->client->profile_photo_url }}" class="w-10 h-10 rounded-full object-cover">
                <div>
                    <p class="font-medium text-dark text-sm">{{ $invoice->client->name }}</p>
                    <p class="text-xs text-muted">{{ $invoice->client->email }}</p>
                </div>
            </div>
            <a href="{{ route('admin.clients.show', $invoice->client) }}" class="btn-secondary btn-sm mt-3 w-full justify-center">View Client</a>
        </div>
    </div>
</div>

@endsection
