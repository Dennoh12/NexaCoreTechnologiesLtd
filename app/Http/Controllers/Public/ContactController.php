<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Service;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)->orderBy('order')->pluck('title');
        return view('public.contact', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'service' => 'nullable|string|max:100',
            'message' => 'required|string|max:2000',
        ]);

        $contact = ContactMessage::create($validated);

        // Notify admin
        app(NotificationService::class)->notifyAdmin(
            'New Contact Message',
            "{$contact->name} sent a contact message.",
            'general',
            route('admin.contact-messages.show', $contact)
        );

        return back()->with('success', 'Your message has been sent! We\'ll get back to you within 24 hours.');
    }
}
