<?php

namespace Tests\Feature;

use App\Models\BlogComment;
use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\Document;
use App\Models\Invoice;
use App\Models\Message;
use App\Models\PortfolioItem;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\Quote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Renders every page with realistic seeded data, so a wrong column name or
 * missing route in any Blade view fails here instead of in production.
 */
class PageSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $client;
    protected Project $project;
    protected Invoice $invoice;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->admin  = User::where('role', 'admin')->firstOrFail();
        $this->client = User::where('role', 'client')->firstOrFail();

        $this->project = Project::create([
            'client_id'    => $this->client->id,
            'title'        => 'Company Website',
            'service_type' => 'Web Development',
            'description'  => 'A new site',
            'status'       => 'in_progress',
            'progress'     => 40,
            'start_date'   => now(),
            'deadline'     => now()->addMonth(),
        ]);
        ProjectMilestone::create(['project_id' => $this->project->id, 'title' => 'Design', 'due_date' => now()]);

        $this->invoice = Invoice::create([
            'client_id'      => $this->client->id,
            'project_id'     => $this->project->id,
            'invoice_number' => 'INV-TEST-0001',
            'items'          => [['description' => 'Design', 'quantity' => 1, 'unit_price' => 1500, 'amount' => 1500]],
            'subtotal'       => 1500,
            'tax_rate'       => 16,
            'total'          => 1740,
            'status'         => 'unpaid',
            'issue_date'     => now(),
            'due_date'       => now()->addWeeks(2),
        ]);

        Document::create([
            'user_id' => $this->client->id, 'project_id' => $this->project->id, 'name' => 'brief.pdf',
            'file_path' => 'documents/brief.pdf', 'file_type' => 'pdf', 'file_size' => 2048,
        ]);
        Message::create(['sender_id' => $this->client->id, 'receiver_id' => $this->admin->id, 'body' => 'Hello']);
        Message::create(['sender_id' => $this->admin->id, 'receiver_id' => $this->client->id, 'body' => 'Hi there', 'file_path' => 'messages/x.pdf', 'file_name' => 'x.pdf']);
        Quote::create(['name' => 'Jane', 'email' => 'jane@example.com', 'company_name' => 'Acme', 'services' => ['Web Development'], 'description' => 'Need a site']);
        ContactMessage::create(['name' => 'John', 'email' => 'john@example.com', 'message' => 'Call me']);

        if ($post = BlogPost::where('status', 'published')->first()) {
            BlogComment::create(['post_id' => $post->id, 'name' => 'Reader', 'email' => 'r@example.com', 'body' => 'Nice post']);
        }
    }

    public function test_public_pages_render(): void
    {
        $urls = ['/', '/about', '/services', '/portfolio', '/blog', '/contact', '/quote', '/sitemap.xml', '/login', '/register'];

        if ($post = BlogPost::where('status', 'published')->first()) {
            $urls[] = route('blog.show', $post->slug, false);
        }
        if ($item = PortfolioItem::first()) {
            $urls[] = route('portfolio.show', $item->id, false);
        }

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_client_pages_render(): void
    {
        $this->actingAs($this->client);

        foreach ([
            route('client.dashboard'),
            route('client.projects.index'),
            route('client.projects.show', $this->project),
            route('client.messages.index'),
            route('client.documents.index'),
            route('client.invoices.index'),
            route('client.invoices.show', $this->invoice),
            route('client.profile.index'),
            route('client.notifications'),
        ] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get(route('client.invoices.show', $this->invoice))->assertSee('1,740.00');
    }

    public function test_admin_pages_render(): void
    {
        $this->actingAs($this->admin);

        $quote   = Quote::first();
        $contact = ContactMessage::first();

        foreach ([
            route('admin.dashboard'),
            route('admin.clients.index'),
            route('admin.clients.create'),
            route('admin.clients.show', $this->client),
            route('admin.clients.edit', $this->client),
            route('admin.projects.index'),
            route('admin.projects.create'),
            route('admin.projects.show', $this->project),
            route('admin.projects.edit', $this->project),
            route('admin.messages.index'),
            route('admin.messages.show', $this->client->id),
            route('admin.quotes.index'),
            route('admin.quotes.show', $quote),
            route('admin.contact-messages.index'),
            route('admin.contact-messages.show', $contact),
            route('admin.invoices.index'),
            route('admin.invoices.create'),
            route('admin.invoices.show', $this->invoice),
            route('admin.invoices.edit', $this->invoice),
            route('admin.blog.index'),
            route('admin.blog.create'),
            route('admin.blog-categories.index'),
            route('admin.blog-comments.index'),
            route('admin.blog-comments.index', ['status' => 'all']),
            route('admin.portfolio.index'),
            route('admin.portfolio.create'),
            route('admin.services.index'),
            route('admin.services.create'),
            route('admin.team.index'),
            route('admin.team.create'),
            route('admin.settings.index'),
            route('admin.notifications.index'),
        ] as $url) {
            $this->get($url)->assertOk();
        }

        if ($post = BlogPost::first()) {
            $this->get(route('admin.blog.edit', $post))->assertOk();
        }
        if ($item = PortfolioItem::first()) {
            $this->get(route('admin.portfolio.edit', $item))->assertOk();
        }
    }

    public function test_home_redirects_by_role(): void
    {
        $this->actingAs($this->admin)->get('/home')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($this->client)->get('/home')->assertRedirect(route('client.dashboard'));
    }

    public function test_clients_cannot_reach_admin_pages(): void
    {
        $this->actingAs($this->client)->get(route('admin.dashboard'))->assertRedirect(route('client.dashboard'));
    }

    public function test_error_page_renders(): void
    {
        $this->get('/this-page-does-not-exist')->assertNotFound()->assertSee('We couldn’t find that page', false);
    }
}
