<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MpesaController extends Controller
{
    public function callback(Request $request, NotificationService $notifications)
    {
        $data = $request->all();
        Log::info('M-Pesa Callback', $data);

        try {
            $body = $data['Body']['stkCallback'] ?? null;
            if (!$body) {
                return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Missing callback body']);
            }

            $checkoutRequestId = $body['CheckoutRequestID'];
            $resultCode        = $body['ResultCode'];

            $payment = Payment::where('checkout_request_id', $checkoutRequestId)->first();
            if (!$payment) {
                return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
            }

            if ($resultCode === 0) {
                // Extract M-Pesa receipt
                $items   = collect($body['CallbackMetadata']['Item'] ?? []);
                $receipt = $items->firstWhere('Name', 'MpesaReceiptNumber')['Value'] ?? null;

                $payment->update([
                    'status'        => 'completed',
                    'mpesa_receipt' => $receipt,
                    'mpesa_response' => $body,
                ]);

                $invoice = $payment->invoice;
                $invoice->update(['status' => 'paid', 'paid_at' => now()]);

                $notifications->notifyInvoicePaid(
                    0, // will notify all admins
                    $invoice->invoice_number,
                    $invoice->client->name
                );
            } else {
                $payment->update(['status' => 'failed', 'mpesa_response' => $body]);
            }
        } catch (\Throwable $e) {
            Log::error('M-Pesa callback error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }
}
