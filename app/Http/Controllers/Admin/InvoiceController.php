<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\InvoiceMail;
use App\Models\Invoice;
use App\Models\Service;
use App\Models\User;
use App\Services\InvoiceService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with(['client', 'project']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('invoice_number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('client', fn($q2) => $q2->where('name', 'like', '%' . $request->search . '%'));
            });
        }

        $invoices = $query->latest()->paginate(15);

        $stats = [
            'total'   => Invoice::sum('total'),
            'paid'    => Invoice::where('status', 'paid')->sum('total'),
            'pending' => Invoice::where('status', 'unpaid')->sum('total'),
            'overdue' => Invoice::where('status', 'overdue')->sum('total'),
        ];

        return view('admin.invoices.index', compact('invoices', 'stats'));
    }

    public function create()
    {
        $clients = User::where('role', 'client')->with('projects')->get();
        return view('admin.invoices.create', compact('clients'));
    }

    public function store(Request $request, NotificationService $notifications)
    {
        $request->validate([
            'client_id'           => 'required|exists:users,id',
            'project_id'          => 'nullable|exists:projects,id',
            'items'               => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.quantity'    => 'required|numeric|min:1',
            'items.*.unit_price'  => 'required|numeric|min:0',
            'issue_date'          => 'required|date',
            'due_date'            => 'nullable|date',
            'tax_rate'            => 'nullable|numeric|min:0|max:100',
            'notes'               => 'nullable|string',
        ]);

        $items    = $request->items;
        $subtotal = collect($items)->sum(fn($i) => $i['quantity'] * $i['unit_price']);
        $taxRate  = (float) ($request->tax_rate ?? 0);
        $total    = $subtotal + ($subtotal * $taxRate / 100);

        $invoice = Invoice::create([
            'client_id'      => $request->client_id,
            'project_id'     => $request->project_id ?: null,
            'invoice_number' => Invoice::generateNumber(),
            'items'          => $items,
            'subtotal'       => $subtotal,
            'tax_rate'       => $taxRate,
            'total'          => $total,
            'issue_date'     => $request->issue_date,
            'due_date'       => $request->due_date,
            'notes'          => $request->notes,
            'status'         => 'unpaid',
        ]);

        $notifications->notifyInvoiceCreated($invoice->client_id, $invoice->invoice_number, $invoice->id);

        return redirect()->route('admin.invoices.show', $invoice)->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['client', 'project', 'payments']);
        return view('admin.invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $clients = User::where('role', 'client')->get();
        return view('admin.invoices.edit', compact('invoice', 'clients'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $request->validate([
            'items'    => 'required|array|min:1',
            'due_date' => 'nullable|date',
            'notes'    => 'nullable|string',
        ]);

        $items    = $request->items;
        $subtotal = collect($items)->sum(fn($i) => $i['quantity'] * $i['unit_price']);
        $taxRate  = (float) ($request->tax_rate ?? $invoice->tax_rate ?? 0);
        $total    = $subtotal + ($subtotal * $taxRate / 100);

        $invoice->update([
            'client_id'  => $request->client_id ?? $invoice->client_id,
            'status'     => $request->status ?? $invoice->status,
            'items'      => $items,
            'subtotal'   => $subtotal,
            'tax_rate'   => $taxRate,
            'total'      => $total,
            'issue_date' => $request->issue_date ?? $invoice->issue_date,
            'due_date'   => $request->due_date,
            'notes'      => $request->notes,
        ]);

        return redirect()->route('admin.invoices.show', $invoice)->with('success', 'Invoice updated.');
    }

    public function markPaid(Invoice $invoice, NotificationService $notifications)
    {
        $invoice->update(['status' => 'paid', 'paid_at' => now()]);
        $notifications->notifyInvoicePaid($invoice->id, $invoice->invoice_number, $invoice->client->name);
        return back()->with('success', 'Invoice marked as paid.');
    }

    public function downloadPdf(Invoice $invoice, InvoiceService $invoiceService)
    {
        $pdf = $invoiceService->generatePdf($invoice);
        return $pdf->download("invoice-{$invoice->invoice_number}.pdf");
    }

    public function sendToClient(Invoice $invoice, NotificationService $notifications)
    {
        $notifications->notifyInvoiceCreated($invoice->client_id, $invoice->invoice_number, $invoice->id);
        Mail::to($invoice->client)->queue(new InvoiceMail($invoice));

        return back()->with('success', 'Invoice emailed to ' . $invoice->client->email . '.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('admin.invoices.index')->with('success', 'Invoice deleted.');
    }
}
