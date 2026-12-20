@extends('layouts.client')
@section('title', 'Invoice ' . $invoice->invoice_number)
@section('page-title', 'Invoice ' . $invoice->invoice_number)

@section('content')
@php
    $setting = fn ($key, $default = '') => \App\Models\Setting::get($key, $default) ?: $default;
    $companyAddress = collect([$setting('address'), $setting('city'), $setting('country')])->filter()->implode(', ') ?: 'Nairobi, Kenya';
    $payable = in_array($invoice->status, ['unpaid', 'overdue']);
    $tax = $invoice->total - $invoice->subtotal;
@endphp

<div class="max-w-5xl mx-auto">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <a href="{{ route('client.invoices.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-muted hover:text-primary transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            All invoices
        </a>
        <a href="{{ route('client.invoices.pdf', $invoice) }}" class="btn-secondary btn-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
            Download PDF
        </a>
    </div>

    <div class="grid lg:grid-cols-3 gap-6 items-start">
        {{-- Invoice document --}}
        <div class="lg:col-span-2 card-flush min-w-0" id="invoice-print">
            <div class="h-1.5 bg-gradient-to-r from-primary to-sky-500"></div>
            <div class="p-5 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:justify-between gap-6">
                    <div>
                        <div class="flex items-center gap-2.5">
                            <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary to-sky-500 text-white font-bold flex items-center justify-center">N</span>
                            <span class="font-bold text-dark">NexaCore Technologies Ltd</span>
                        </div>
                        <p class="mt-3 text-sm text-muted">{{ $companyAddress }}</p>
                        <p class="text-sm text-muted">{{ $setting('contact_email', 'info@nexacoretech.co.ke') }}</p>
                    </div>
                    <div class="sm:text-right">
                        <p class="text-xs font-semibold uppercase tracking-widest text-muted">Invoice</p>
                        <p class="mt-1 text-2xl font-bold text-dark">{{ $invoice->invoice_number }}</p>
                        <div class="mt-2">{!! $invoice->status_badge !!}</div>
                    </div>
                </div>

                <div class="mt-8 grid grid-cols-2 sm:grid-cols-3 gap-5 rounded-xl bg-slate-50 p-4 sm:p-5">
                    <div class="col-span-2 sm:col-span-1 min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider text-muted">Billed to</p>
                        <p class="mt-1.5 font-semibold text-dark truncate">{{ $invoice->client->name }}</p>
                        @if($invoice->client->company_name)<p class="text-sm text-muted truncate">{{ $invoice->client->company_name }}</p>@endif
                        <p class="text-sm text-muted truncate">{{ $invoice->client->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-muted">Issued</p>
                        <p class="mt-1.5 text-sm font-medium text-dark">{{ ($invoice->issue_date ?? $invoice->created_at)->format('M j, Y') }}</p>
                        @if($invoice->project)
                        <p class="mt-3 text-xs font-semibold uppercase tracking-wider text-muted">Project</p>
                        <p class="mt-1.5 text-sm font-medium text-dark break-words">{{ $invoice->project->title }}</p>
                        @endif
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-muted">Due</p>
                        <p class="mt-1.5 text-sm font-medium {{ $payable && $invoice->due_date->isPast() ? 'text-red-600' : 'text-dark' }}">{{ $invoice->due_date->format('M j, Y') }}</p>
                        @if($invoice->paid_at)
                        <p class="mt-3 text-xs font-semibold uppercase tracking-wider text-muted">Paid</p>
                        <p class="mt-1.5 text-sm font-medium text-emerald-600">{{ $invoice->paid_at->format('M j, Y H:i') }}</p>
                        @endif
                    </div>
                </div>

                {{-- Items: stacked on mobile, table from sm --}}
                <div class="mt-8">
                    <div class="hidden sm:grid grid-cols-[1fr_4rem_8rem_8rem] gap-4 pb-3 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-muted">
                        <span>Description</span><span class="text-right">Qty</span><span class="text-right">Unit price</span><span class="text-right">Amount</span>
                    </div>
                    <ul class="divide-y divide-slate-100">
                        @foreach($invoice->items as $item)
                        <li class="py-4 sm:grid sm:grid-cols-[1fr_4rem_8rem_8rem] sm:gap-4 text-sm">
                            <p class="font-medium text-dark break-words">{{ $item['description'] }}</p>
                            <p class="sm:hidden mt-1 text-xs text-muted">{{ $item['quantity'] }} × KES {{ number_format($item['unit_price'], 2) }}</p>
                            <p class="hidden sm:block text-right text-slate-600">{{ $item['quantity'] }}</p>
                            <p class="hidden sm:block text-right text-slate-600">{{ number_format($item['unit_price'], 2) }}</p>
                            <p class="mt-1 sm:mt-0 text-right font-semibold text-dark">KES {{ number_format($item['amount'], 2) }}</p>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <dl class="mt-2 pt-5 border-t border-slate-200 ml-auto sm:max-w-xs space-y-2 text-sm">
                    <div class="flex justify-between gap-4"><dt class="text-muted">Subtotal</dt><dd class="text-dark">KES {{ number_format($invoice->subtotal, 2) }}</dd></div>
                    @if($invoice->tax_rate > 0)
                    <div class="flex justify-between gap-4"><dt class="text-muted">Tax ({{ rtrim(rtrim(number_format($invoice->tax_rate, 2), '0'), '.') }}%)</dt><dd class="text-dark">KES {{ number_format($tax, 2) }}</dd></div>
                    @endif
                    <div class="flex justify-between items-baseline gap-4 pt-3 border-t border-slate-100">
                        <dt class="font-semibold text-dark">Total</dt>
                        <dd class="text-xl font-bold text-primary">KES {{ number_format($invoice->total, 2) }}</dd>
                    </div>
                </dl>

                @if($invoice->notes)
                <div class="mt-8 rounded-xl bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-muted">Notes</p>
                    <p class="mt-1.5 text-sm text-slate-600 whitespace-pre-line">{{ $invoice->notes }}</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Payment panel --}}
        <aside class="space-y-6 lg:sticky lg:top-24 min-w-0">
            @if($payable)
            <div class="card">
                <p class="text-sm text-muted">Amount due</p>
                <p class="mt-1 text-3xl font-bold text-dark tracking-tight">KES {{ number_format($invoice->total, 2) }}</p>
                <p class="mt-1 text-xs {{ $invoice->due_date->isPast() ? 'text-red-600 font-medium' : 'text-muted' }}">
                    {{ $invoice->due_date->isPast() ? 'Overdue since' : 'Due' }} {{ $invoice->due_date->format('M j, Y') }}
                </p>

                <form method="POST" action="{{ route('client.invoices.pay', $invoice) }}" class="mt-6 pt-6 border-t border-slate-100 space-y-4">
                    @csrf
                    <div class="flex items-center gap-2.5">
                        <span class="w-9 h-9 rounded-lg bg-emerald-600 text-white text-xs font-extrabold flex items-center justify-center">M</span>
                        <div>
                            <p class="text-sm font-semibold text-dark">Pay with M-Pesa</p>
                            <p class="text-xs text-muted">Instant STK push to your phone</p>
                        </div>
                    </div>
                    <div>
                        <label for="phone" class="label">M-Pesa phone number</label>
                        <input id="phone" type="tel" name="phone" required inputmode="tel" autocomplete="tel"
                               class="input @error('phone') border-red-400 @enderror" placeholder="0712 345 678"
                               value="{{ old('phone', auth()->user()->phone) }}">
                        @error('phone') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="btn-success w-full py-3">Send payment request</button>
                    <p class="text-xs text-muted leading-relaxed">You'll get a prompt on your phone — enter your M-Pesa PIN to complete the payment. This page updates once we receive confirmation.</p>
                </form>
            </div>
            @else
            <div class="card text-center">
                <span class="mx-auto w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                </span>
                <p class="mt-3 font-semibold text-dark">{{ $invoice->status === 'paid' ? 'Paid in full' : 'No payment due' }}</p>
                @if($invoice->paid_at)<p class="mt-1 text-sm text-muted">on {{ $invoice->paid_at->format('M j, Y') }}</p>@endif
                <p class="mt-1 text-sm text-muted">Thank you for your business.</p>
            </div>
            @endif

            <div class="card">
                <p class="text-sm font-semibold text-dark">Questions about this invoice?</p>
                <p class="mt-1 text-sm text-muted">Our billing team is happy to help.</p>
                <a href="{{ route('client.messages.index') }}" class="btn-secondary w-full mt-4">Message us</a>
            </div>
        </aside>
    </div>
</div>

@endsection
