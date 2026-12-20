<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\InvoiceService;
use App\Services\MpesaService;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = auth()->user()->invoices()->with('project')->latest()->paginate(10);
        return view('client.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        abort_unless($invoice->client_id === auth()->id(), 403);
        $invoice->load(['project', 'payments']);
        return view('client.invoices.show', compact('invoice'));
    }

    public function downloadPdf(Invoice $invoice, InvoiceService $invoiceService)
    {
        abort_unless($invoice->client_id === auth()->id(), 403);
        $pdf = $invoiceService->generatePdf($invoice);
        return $pdf->download("invoice-{$invoice->invoice_number}.pdf");
    }

    public function pay(Request $request, Invoice $invoice, MpesaService $mpesa, NotificationService $notifications)
    {
        abort_unless($invoice->client_id === auth()->id(), 403);
        abort_unless($invoice->status === 'unpaid' || $invoice->status === 'overdue', 422);

        $request->validate([
            'phone' => ['required', 'string', 'regex:/^(?:\+?254|0)[17]\d{8}$/'],
        ], [
            'phone.regex' => 'Enter a valid Safaricom number, e.g. 0712345678.',
        ]);

        $result = $mpesa->stkPush(
            $request->phone,
            (float) $invoice->total,
            $invoice->invoice_number,
            'Invoice Payment - ' . config('app.name')
        );

        if ($result['success']) {
            Payment::create([
                'invoice_id'          => $invoice->id,
                'phone'               => $request->phone,
                'amount'              => $invoice->total,
                'checkout_request_id' => $result['checkout_request_id'],
                'status'              => 'pending',
            ]);

            return back()->with('success', 'STK Push sent to your phone. Enter your M-Pesa PIN to complete payment.');
        }

        return back()->with('error', $result['message']);
    }
}
