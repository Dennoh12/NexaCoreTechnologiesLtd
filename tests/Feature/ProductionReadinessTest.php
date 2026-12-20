<?php

namespace Tests\Feature;

use App\Events\MessageSent;
use App\Mail\InvoiceMail;
use App\Models\ContactMessage;
use App\Models\Document;
use App\Models\Invoice;
use App\Models\Message;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductionReadinessTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $client;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin  = User::factory()->create(['role' => 'admin']);
        $this->client = User::factory()->create(['role' => 'client']);
    }

    public function test_chat_attachments_are_private_and_only_participants_can_download(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        Event::fake([MessageSent::class]);

        $this->actingAs($this->client)->post(route('client.messages.store'), [
            'file' => UploadedFile::fake()->create('spec.pdf', 10, 'application/pdf'),
        ])->assertSessionHas('success');

        $message = Message::firstOrFail();
        Storage::disk('local')->assertExists($message->file_path);
        Storage::disk('public')->assertMissing($message->file_path);
        Event::assertDispatched(MessageSent::class);

        $this->actingAs($this->admin)->get($message->attachment_url)->assertOk();

        $stranger = User::factory()->create(['role' => 'client']);
        $this->actingAs($stranger)->get($message->attachment_url)->assertForbidden();
    }

    public function test_empty_chat_message_is_rejected(): void
    {
        $this->actingAs($this->client)->post(route('client.messages.store'), ['body' => ''])
            ->assertSessionHasErrors('body');
    }

    public function test_client_documents_are_stored_privately(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $this->actingAs($this->client)->post(route('client.documents.store'), [
            'name' => 'Contract',
            'file' => UploadedFile::fake()->create('contract.pdf', 10, 'application/pdf'),
        ]);

        $document = Document::firstOrFail();
        Storage::disk('local')->assertExists($document->file_path);
        Storage::disk('public')->assertMissing($document->file_path);

        $this->actingAs($this->client)->get(route('client.documents.download', $document))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.documents.download', $document))->assertOk();
    }

    public function test_maintenance_mode_blocks_visitors_but_not_admins(): void
    {
        Setting::set('maintenance_mode', '1');

        $this->get('/')->assertStatus(503)->assertSee('scheduled maintenance', false);
        $this->get('/login')->assertOk();
        $this->actingAs($this->admin)->get('/')->assertOk();

        Setting::set('maintenance_mode', '0');
        $this->get('/')->assertOk();
    }

    public function test_contact_form_saves_to_admin_inbox(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Jane', 'email' => 'jane@example.com', 'message' => 'Please call me',
        ])->assertSessionHas('success');

        $contact = ContactMessage::firstOrFail();
        $this->actingAs($this->admin)->get(route('admin.contact-messages.show', $contact))
            ->assertOk()->assertSee('Please call me');
        $this->assertTrue($contact->fresh()->is_read);
    }

    public function test_honeypot_silently_drops_bot_submissions(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Bot', 'email' => 'bot@example.com', 'message' => 'spam', 'website_url' => 'http://spam.test',
        ])->assertSessionHas('success');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_form_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('contact.store'), ['name' => 'A', 'email' => 'a@example.com', 'message' => 'hi']);
        }

        $this->post(route('contact.store'), ['name' => 'A', 'email' => 'a@example.com', 'message' => 'hi'])
            ->assertStatus(429);
    }

    public function test_send_to_client_emails_invoice_with_pdf(): void
    {
        Mail::fake();

        $invoice = Invoice::create([
            'client_id' => $this->client->id, 'invoice_number' => 'INV-MAIL-1', 'items' => [],
            'subtotal' => 100, 'total' => 100, 'status' => 'unpaid', 'issue_date' => now(),
        ]);

        $this->actingAs($this->admin)->post(route('admin.invoices.send', $invoice))->assertSessionHas('success');

        Mail::assertQueued(InvoiceMail::class, fn ($mail) => $mail->hasTo($this->client->email));
    }

    public function test_mark_paid_button_works(): void
    {
        $invoice = Invoice::create([
            'client_id' => $this->client->id, 'invoice_number' => 'INV-PAID-1', 'items' => [],
            'subtotal' => 100, 'total' => 100, 'status' => 'unpaid', 'issue_date' => now(),
        ]);

        $this->actingAs($this->admin)->put(route('admin.invoices.markPaid', $invoice))->assertSessionHas('success');

        $this->assertSame('paid', $invoice->fresh()->status);
    }
}
