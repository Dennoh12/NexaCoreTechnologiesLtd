<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MpesaController extends Controller
{
    public function callback(Request $request, NotificationService $notifications)
    {
        // Safaricom does not sign callbacks, so the callback URL carries a shared secret
        $secret = (string) config('mpesa.callback_secret');
        if ($secret === '' || !hash_equals($secret, (string) $request->query('token'))) {
            Log::warning('M-Pesa callback rejected: invalid token', ['ip' => $request->ip()]);
            abort(403);
        }

        $data = $request->all();
        Log::info('M-Pesa Callback', $data);

        try {
            $body = $data['Body']['stkCallback'] ?? null;
            if (!$body || empty($body['CheckoutRequestID'])) {
                return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Missing callback body']);
            }

            $paidInvoice = DB::transaction(function () use ($body) {
                $payment = Payment::where('checkout_request_id', $body['CheckoutRequestID'])
                    ->lockForUpdate()
                    ->first();

                // Unknown or already processed — Safaricom may retry callbacks
                if (!$payment || $payment->status !== 'pending') {
                    return null;
                }

                if ((int) $body['ResultCode'] !== 0) {
                    $payment->update(['status' => 'failed', 'mpesa_response' => $body]);
                    return null;
                }

                $items   = collect($body['CallbackMetadata']['Item'] ?? []);
                $receipt = $items->firstWhere('Name', 'MpesaReceiptNumber')['Value'] ?? null;
                $amount  = (float) ($items->firstWhere('Name', 'Amount')['Value'] ?? 0);

                // STK Push rounds the amount up to a whole shilling
                if ($amount < floor((float) $payment->amount)) {
                    Log::warning('M-Pesa amount mismatch', [
                        'payment_id' => $payment->id,
                        'expected'   => $payment->amount,
                        'received'   => $amount,
                    ]);
                    $payment->update(['status' => 'failed', 'mpesa_receipt' => $receipt, 'mpesa_response' => $body]);
                    return null;
                }

                $payment->update([
                    'status'         => 'completed',
                    'mpesa_receipt'  => $receipt,
                    'mpesa_response' => $body,
                ]);

                $invoice = $payment->invoice;
                $invoice->update(['status' => 'paid', 'paid_at' => now()]);

                return $invoice;
            });

            if ($paidInvoice) {
                $notifications->notifyInvoicePaid(
                    $paidInvoice->id,
                    $paidInvoice->invoice_number,
                    $paidInvoice->client->name
                );
            }
        } catch (\Throwable $e) {
            Log::error('M-Pesa callback error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }
}
