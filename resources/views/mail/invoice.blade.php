<x-mail::message>
# Hello {{ $invoice->client->name }},

Please find attached invoice **{{ $invoice->invoice_number }}** for **KES {{ number_format($invoice->total, 2) }}**.

@if($invoice->due_date)
Payment is due by **{{ $invoice->due_date->format('d M Y') }}**.
@endif

You can view the invoice and pay instantly with M-Pesa from your client portal.

<x-mail::button :url="$url">
View & Pay Invoice
</x-mail::button>

If you have any questions, just reply to this email.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
