<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    protected User $client;
    protected Invoice $invoice;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'mpesa.consumer_key'    => 'key',
            'mpesa.consumer_secret' => 'secret',
            'mpesa.shortcode'       => '174379',
            'mpesa.passkey'         => 'passkey',
            'mpesa.callback_url'    => 'https://example.test/api/mpesa/callback',
            'mpesa.callback_secret' => 'cb-secret',
        ]);

        User::factory()->create(['role' => 'admin']);
        $this->client  = User::factory()->create(['role' => 'client']);
        $this->invoice = Invoice::create([
            'client_id'      => $this->client->id,
            'invoice_number' => 'INV-PAY-0001',
            'items'          => [],
            'subtotal'       => 1500,
            'total'          => 1740.50,
            'status'         => 'unpaid',
            'issue_date'     => now(),
        ]);
    }

    public function test_stk_push_sends_invoice_total_and_secret_callback_url(): void
    {
        Http::fake([
            '*/oauth/*'          => Http::response(['access_token' => 'tok']),
            '*/stkpush/*'        => Http::response(['ResponseCode' => '0', 'CheckoutRequestID' => 'ws_CO_1', 'CustomerMessage' => 'ok']),
        ]);

        $this->actingAs($this->client)
            ->post(route('client.invoices.pay', $this->invoice), ['phone' => '0712345678'])
            ->assertSessionHas('success');

        Http::assertSent(fn ($request) => str_contains($request->url(), 'stkpush')
            && $request['Amount'] === 1741
            && $request['PhoneNumber'] === '254712345678'
            && $request['CallBackURL'] === 'https://example.test/api/mpesa/callback?token=cb-secret');

        $this->assertDatabaseHas('payments', ['checkout_request_id' => 'ws_CO_1', 'amount' => 1740.50, 'status' => 'pending']);
    }

    public function test_invalid_phone_is_rejected(): void
    {
        Http::fake();

        $this->actingAs($this->client)
            ->post(route('client.invoices.pay', $this->invoice), ['phone' => '12345'])
            ->assertSessionHasErrors('phone');

        Http::assertNothingSent();
    }

    public function test_callback_without_valid_token_is_rejected(): void
    {
        $this->makePendingPayment();

        $this->postJson('/api/mpesa/callback', $this->callbackPayload(1741))->assertForbidden();
        $this->postJson('/api/mpesa/callback?token=wrong', $this->callbackPayload(1741))->assertForbidden();

        $this->assertSame('unpaid', $this->invoice->fresh()->status);
    }

    public function test_successful_callback_marks_invoice_paid_and_notifies_admin(): void
    {
        $payment = $this->makePendingPayment();

        $this->postJson('/api/mpesa/callback?token=cb-secret', $this->callbackPayload(1741))
            ->assertOk()->assertJson(['ResultCode' => 0]);

        $this->assertSame('completed', $payment->fresh()->status);
        $this->assertSame('QK123ABC', $payment->fresh()->mpesa_receipt);
        $this->assertSame('paid', $this->invoice->fresh()->status);
        $this->assertDatabaseHas('notifications_custom', [
            'title'      => 'Invoice Paid',
            'action_url' => route('admin.invoices.show', $this->invoice->id),
        ]);
    }

    public function test_underpayment_does_not_mark_invoice_paid(): void
    {
        $payment = $this->makePendingPayment();

        $this->postJson('/api/mpesa/callback?token=cb-secret', $this->callbackPayload(1))->assertOk();

        $this->assertSame('failed', $payment->fresh()->status);
        $this->assertSame('unpaid', $this->invoice->fresh()->status);
    }

    public function test_repeated_callback_is_processed_once(): void
    {
        $this->makePendingPayment();

        $this->postJson('/api/mpesa/callback?token=cb-secret', $this->callbackPayload(1741));
        $this->postJson('/api/mpesa/callback?token=cb-secret', $this->callbackPayload(1741));

        $this->assertDatabaseCount('notifications_custom', 1);
    }

    protected function makePendingPayment(): Payment
    {
        return Payment::create([
            'invoice_id'          => $this->invoice->id,
            'phone'               => '254712345678',
            'amount'              => 1740.50,
            'checkout_request_id' => 'ws_CO_1',
            'status'              => 'pending',
        ]);
    }

    protected function callbackPayload(int $amount): array
    {
        return ['Body' => ['stkCallback' => [
            'MerchantRequestID' => 'm1',
            'CheckoutRequestID' => 'ws_CO_1',
            'ResultCode'        => 0,
            'ResultDesc'        => 'The service request is processed successfully.',
            'CallbackMetadata'  => ['Item' => [
                ['Name' => 'Amount', 'Value' => $amount],
                ['Name' => 'MpesaReceiptNumber', 'Value' => 'QK123ABC'],
                ['Name' => 'PhoneNumber', 'Value' => 254712345678],
            ]],
        ]]];
    }
}
