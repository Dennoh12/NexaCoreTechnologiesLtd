<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #1E293B; background: #fff; }
        .page { padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px; }
        .logo-block .logo-icon { width: 48px; height: 48px; background: #1D4ED8; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-bottom: 8px; }
        .logo-icon span { color: white; font-weight: bold; font-size: 22px; }
        .company-name { font-size: 16px; font-weight: bold; color: #0F172A; }
        .company-sub { font-size: 11px; color: #64748B; margin-top: 2px; }
        .invoice-meta { text-align: right; }
        .invoice-title { font-size: 28px; font-weight: bold; color: #1D4ED8; letter-spacing: 2px; }
        .invoice-number { font-size: 13px; font-weight: 600; color: #0F172A; margin-top: 4px; }
        .status-badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 10px; font-weight: 600; margin-top: 6px; }
        .status-paid { background: #DCFCE7; color: #166534; }
        .status-unpaid { background: #FEF9C3; color: #854D0E; }
        .status-overdue { background: #FEE2E2; color: #991B1B; }
        .bill-section { display: flex; justify-content: space-between; margin-bottom: 32px; }
        .bill-to h4, .invoice-details h4 { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #64748B; margin-bottom: 8px; }
        .bill-to p, .invoice-details p { margin-bottom: 3px; }
        .bill-to .name { font-weight: 600; font-size: 13px; color: #0F172A; }
        .detail-row { display: flex; justify-content: space-between; gap: 40px; font-size: 11px; margin-bottom: 4px; }
        .detail-row span:first-child { color: #64748B; }
        .detail-row span:last-child { font-weight: 500; color: #0F172A; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        thead tr { background: #F8FAFC; }
        th { padding: 10px 12px; text-align: left; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748B; font-weight: 600; border-bottom: 1px solid #E2E8F0; }
        th.right, td.right { text-align: right; }
        td { padding: 10px 12px; border-bottom: 1px solid #F1F5F9; font-size: 11px; color: #1E293B; }
        .totals { float: right; width: 240px; }
        .total-row { display: flex; justify-content: space-between; padding: 5px 0; font-size: 11px; }
        .total-row span:first-child { color: #64748B; }
        .total-row span:last-child { font-weight: 500; color: #0F172A; }
        .grand-total { border-top: 2px solid #E2E8F0; margin-top: 4px; padding-top: 8px; font-size: 14px; font-weight: bold; }
        .grand-total span:last-child { color: #1D4ED8; }
        .notes { clear: both; padding-top: 16px; border-top: 1px solid #E2E8F0; margin-top: 20px; }
        .notes h4 { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #64748B; margin-bottom: 6px; }
        .notes p { font-size: 11px; color: #475569; line-height: 1.6; }
        .footer { margin-top: 48px; padding-top: 16px; border-top: 1px solid #E2E8F0; text-align: center; font-size: 10px; color: #94A3B8; }
    </style>
</head>
<body>
<div class="page">
    {{-- Header --}}
    <div class="header">
        <div class="logo-block">
            <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('images/logo-mark.png'))) }}" alt="" style="height: 48px; margin-bottom: 8px;">
            <div class="company-name">NexaCore Technologies Ltd</div>
            <div class="company-sub">Nairobi, Kenya | info@nexacoretech.co.ke</div>
            <div class="company-sub">+254 700 000 000</div>
        </div>
        <div class="invoice-meta">
            <div class="invoice-title">INVOICE</div>
            <div class="invoice-number">{{ $invoice->invoice_number }}</div>
            <div>
                <span class="status-badge status-{{ $invoice->status }}">{{ strtoupper($invoice->status) }}</span>
            </div>
        </div>
    </div>

    {{-- Bill To & Invoice Details --}}
    <div class="bill-section">
        <div class="bill-to">
            <h4>Bill To</h4>
            <p class="name">{{ $invoice->client->name }}</p>
            @if($invoice->client->company_name)
            <p>{{ $invoice->client->company_name }}</p>
            @endif
            <p>{{ $invoice->client->email }}</p>
            @if($invoice->client->phone)
            <p>{{ $invoice->client->phone }}</p>
            @endif
        </div>
        <div class="invoice-details">
            <h4>Invoice Details</h4>
            <div class="detail-row"><span>Invoice Number</span><span>{{ $invoice->invoice_number }}</span></div>
            <div class="detail-row"><span>Issue Date</span><span>{{ $invoice->issue_date->format('d M Y') }}</span></div>
            @if($invoice->due_date)
            <div class="detail-row"><span>Due Date</span><span>{{ $invoice->due_date->format('d M Y') }}</span></div>
            @endif
            @if($invoice->project)
            <div class="detail-row"><span>Project</span><span>{{ $invoice->project->title }}</span></div>
            @endif
        </div>
    </div>

    {{-- Line Items --}}
    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th class="right" style="width:60px">Qty</th>
                <th class="right" style="width:110px">Unit Price</th>
                <th class="right" style="width:110px">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
            <tr>
                <td>{{ $item['description'] }}</td>
                <td class="right">{{ $item['quantity'] }}</td>
                <td class="right">KES {{ number_format($item['unit_price'], 2) }}</td>
                <td class="right">KES {{ number_format($item['quantity'] * $item['unit_price'], 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Totals --}}
    <div class="totals">
        <div class="total-row"><span>Subtotal</span><span>KES {{ number_format($invoice->subtotal, 2) }}</span></div>
        @if($invoice->tax_rate > 0)
        <div class="total-row"><span>Tax ({{ $invoice->tax_rate }}%)</span><span>KES {{ number_format($invoice->total - $invoice->subtotal, 2) }}</span></div>
        @endif
        <div class="total-row grand-total"><span>Total Due</span><span>KES {{ number_format($invoice->total, 2) }}</span></div>
        @if($invoice->status === 'paid' && $invoice->paid_at)
        <div class="total-row" style="margin-top:4px;font-size:10px;color:#166534;"><span>✓ Paid on {{ $invoice->paid_at->format('d M Y') }}</span></div>
        @endif
    </div>

    @if($invoice->notes)
    <div class="notes">
        <h4>Notes</h4>
        <p>{{ $invoice->notes }}</p>
    </div>
    @endif

    <div class="footer">
        <p>Thank you for your business! — NexaCore Technologies Ltd | Nairobi, Kenya</p>
        <p>Questions? Contact us at info@nexacoretech.co.ke or +254 700 000 000</p>
    </div>
</div>
</body>
</html>
