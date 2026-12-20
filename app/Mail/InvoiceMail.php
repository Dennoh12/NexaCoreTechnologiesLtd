<?php

namespace App\Mail;

use App\Models\Invoice;
use App\Services\InvoiceService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Invoice $invoice)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Invoice {$this->invoice->invoice_number} from " . config('app.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.invoice',
            with: ['url' => route('client.invoices.show', $this->invoice)],
        );
    }

    public function attachments(): array
    {
        $invoice = $this->invoice;

        return [
            Attachment::fromData(
                fn () => app(InvoiceService::class)->generatePdf($invoice)->output(),
                "invoice-{$invoice->invoice_number}.pdf"
            )->withMime('application/pdf'),
        ];
    }
}
