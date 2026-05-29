@extends('layouts.client')
@section('title', 'Invoice ' . $invoice->invoice_number)
@section('page-title', 'Invoice ' . $invoice->invoice_number)

@section('content')

<div class="max-w-3xl mx-auto">
    {{-- Actions --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <a href="{{ route('client.invoices.index') }}" class="inline-flex items-center gap-1 text-sm text-muted hover:text-primary transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Invoices
        </a>
        <div class="flex gap-2">
            <a href="{{ route('client.invoices.pdf', $invoice) }}" class="btn-secondary btn-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Download PDF
            </a>
        </div>
    </div>

    <div class="card" id="invoice-print">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row justify-between gap-4 mb-8">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold">N</span>
                    </div>
                    <span class="font-bold text-dark text-lg">NexaCore Technologies Ltd</span>
                </div>
                <p class="text-muted text-sm">Nairobi, Kenya</p>
                <p class="text-muted text-sm">info@nexacoretech.co.ke</p>
            </div>
            <div class="text-right">
                <p class="text-3xl font-bold text-dark">INVOICE</p>
                <p class="text-primary font-semibold text-lg mt-1">{{ $invoice->invoice_number }}</p>
                <div class="mt-2">{!! $invoice->status_badge !!}</div>
            </div>
        </div>

        {{-- Bill To --}}
        <div class="grid sm:grid-cols-2 gap-6 mb-8 p-4 bg-slate-50 rounded-lg">
            <div>
                <p class="text-xs text-muted font-medium uppercase mb-1">Bill To</p>
                <p class="font-semibold text-dark">{{ $invoice->client->name }}</p>
                @if($invoice->client->company_name)
                <p class="text-sm text-muted">{{ $invoice->client->company_name }}</p>
                @endif
                <p class="text-sm text-muted">{{ $invoice->client->email }}</p>
            </div>
            <div class="sm:text-right">
                <div class="space-y-1 text-sm">
                    <div><span class="text-muted">Due Date:</span> <span class="font-medium">{{ $invoice->due_date->format('d/m/Y') }}</span></div>
                    @if($invoice->project)
                    <div><span class="text-muted">Project:</span> <span class="font-medium">{{ $invoice->project->title }}</span></div>
                    @endif
                    @if($invoice->paid_at)
                    <div><span class="text-muted">Paid On:</span> <span class="font-medium text-green-600">{{ $invoice->paid_at->format('d/m/Y H:i') }}</span></div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Items --}}
        <div class="overflow-x-auto mb-6">
            <table class="w-full">
                <thead>
                    <tr class="border-b-2 border-slate-200">
                        <th class="text-left py-3 text-sm font-semibold text-dark">Description</th>
                        <th class="text-right py-3 text-sm font-semibold text-dark">Qty</th>
                        <th class="text-right py-3 text-sm font-semibold text-dark">Unit Price</th>
                        <th class="text-right py-3 text-sm font-semibold text-dark">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->items as $item)
                    <tr class="border-b border-slate-50">
                        <td class="py-3 text-sm text-nexatext">{{ $item['description'] }}</td>
                        <td class="py-3 text-sm text-nexatext text-right">{{ $item['quantity'] }}</td>
                        <td class="py-3 text-sm text-nexatext text-right">KES {{ number_format($item['unit_price'], 2) }}</td>
                        <td class="py-3 text-sm font-medium text-dark text-right">KES {{ number_format($item['amount'], 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-slate-200">
                        <td colspan="3" class="py-3 text-right font-bold text-dark">Total Amount:</td>
                        <td class="py-3 text-right font-bold text-xl text-primary">KES {{ number_format($invoice->total_amount, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if($invoice->notes)
        <div class="p-4 bg-slate-50 rounded-lg mb-6">
            <p class="text-xs text-muted font-medium uppercase mb-1">Notes</p>
            <p class="text-sm text-nexatext">{{ $invoice->notes }}</p>
        </div>
        @endif
    </div>

    {{-- Payment --}}
    @if($invoice->status === 'unpaid' || $invoice->status === 'overdue')
    <div class="card mt-6" x-data="{ showPayment: false }">
        <h3 class="font-semibold text-dark mb-4">Pay This Invoice</h3>
        <button @click="showPayment = !showPayment" class="btn-primary">
            Pay with M-Pesa — KES {{ number_format($invoice->total_amount, 2) }}
        </button>
        <div x-show="showPayment" x-transition class="mt-5 p-4 bg-green-50 border border-green-200 rounded-lg">
            <div class="flex items-center gap-2 mb-3">
                <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center">
                    <span class="text-white text-xs font-bold">M</span>
                </div>
                <p class="font-semibold text-dark text-sm">M-Pesa STK Push Payment</p>
            </div>
            <form method="POST" action="{{ route('client.invoices.pay', $invoice) }}" class="space-y-3">
                @csrf
                <div>
                    <label class="label">M-Pesa Phone Number *</label>
                    <input type="tel" name="phone" required class="input" placeholder="e.g. 0712345678 or +254712345678"
                           value="{{ auth()->user()->phone }}">
                    <p class="text-xs text-muted mt-1">You will receive an STK push notification to enter your M-Pesa PIN.</p>
                </div>
                <button type="submit" class="w-full py-3 bg-green-600 text-white font-bold rounded-lg hover:bg-green-700 transition-colors">
                    Send Payment Request — KES {{ number_format($invoice->total_amount, 2) }}
                </button>
            </form>
        </div>
    </div>
    @endif

</div>

@endsection
