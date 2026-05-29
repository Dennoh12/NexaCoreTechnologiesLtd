<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use App\Models\Service;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)->orderBy('order')->pluck('title');
        return view('public.quote', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:100',
            'email'        => 'required|email|max:255',
            'phone'        => 'nullable|string|max:20',
            'company_name' => 'nullable|string|max:255',
            'services'     => 'required|array|min:1',
            'services.*'   => 'string',
            'description'  => 'required|string|max:3000',
            'budget'       => 'nullable|string|max:100',
            'timeline'     => 'nullable|string|max:100',
            'source'       => 'nullable|string|max:100',
        ]);

        $quote = Quote::create($validated);

        app(NotificationService::class)->notifyNewQuote($quote->id, $quote->name);

        return back()->with('success', 'Your quote request has been submitted! We\'ll review it and get back to you within 24 hours.');
    }
}
