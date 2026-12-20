<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\User;

class NotificationService
{
    public function notify(int $userId, string $title, string $body, string $type = 'general', ?string $actionUrl = null): void
    {
        AppNotification::create([
            'user_id'    => $userId,
            'title'      => $title,
            'body'       => $body,
            'type'       => $type,
            'action_url' => $actionUrl,
        ]);
    }

    public function notifyAdmin(string $title, string $body, string $type = 'general', ?string $actionUrl = null): void
    {
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $this->notify($admin->id, $title, $body, $type, $actionUrl);
        }
    }

    public function notifyNewQuote(int $quoteId, string $clientName): void
    {
        $this->notifyAdmin(
            'New Quote Request',
            "{$clientName} submitted a new service quote request.",
            'quote',
            route('admin.quotes.show', $quoteId)
        );
    }

    public function notifyNewClient(int $userId, string $name): void
    {
        $this->notifyAdmin(
            'New Client Registered',
            "{$name} just registered as a new client.",
            'client',
            route('admin.clients.show', $userId)
        );
    }

    public function notifyNewMessage(int $adminId, int $fromUserId, string $fromName): void
    {
        $this->notify(
            $adminId,
            'New Message',
            "{$fromName} sent you a message.",
            'message',
            route('admin.messages.show', $fromUserId)
        );
    }

    public function notifyClientMessage(int $clientId, string $adminName): void
    {
        $this->notify(
            $clientId,
            'New Message from Admin',
            "{$adminName} sent you a message.",
            'message',
            route('client.messages.index')
        );
    }

    public function notifyProjectCreated(int $clientId, string $projectName, int $projectId): void
    {
        $this->notify(
            $clientId,
            'New Project Created',
            "Project '{$projectName}' has been created for you.",
            'project',
            route('client.projects.show', $projectId)
        );
    }

    public function notifyProjectUpdated(int $clientId, string $projectName, int $projectId): void
    {
        $this->notify(
            $clientId,
            'Project Updated',
            "Your project '{$projectName}' has been updated.",
            'project',
            route('client.projects.show', $projectId)
        );
    }

    public function notifyInvoiceCreated(int $clientId, string $invoiceNumber, int $invoiceId): void
    {
        $this->notify(
            $clientId,
            'New Invoice',
            "Invoice #{$invoiceNumber} has been generated for you.",
            'invoice',
            route('client.invoices.show', $invoiceId)
        );
    }

    public function notifyInvoicePaid(int $invoiceId, string $invoiceNumber, string $clientName): void
    {
        $this->notifyAdmin(
            'Invoice Paid',
            "{$clientName} paid Invoice #{$invoiceNumber}.",
            'invoice',
            route('admin.invoices.show', $invoiceId)
        );
    }
}
