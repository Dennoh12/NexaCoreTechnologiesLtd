<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Quote;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class QuoteController extends Controller
{
    public function index(Request $request)
    {
        $query = Quote::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $quotes = $query->latest()->paginate(15);
        return view('admin.quotes.index', compact('quotes'));
    }

    public function show(Quote $quote)
    {
        return view('admin.quotes.show', compact('quote'));
    }

    public function updateStatus(Request $request, Quote $quote)
    {
        $request->validate(['status' => 'required|in:new,reviewed,converted,rejected']);
        $quote->update(['status' => $request->status]);
        return back()->with('success', 'Quote status updated.');
    }

    public function convert(Request $request, Quote $quote)
    {
        // Find or create client user
        $client = User::firstOrCreate(
            ['email' => $quote->email],
            [
                'name'         => $quote->name,
                'phone'        => $quote->phone,
                'company_name' => $quote->company_name,
                'role'         => 'client',
                'password'     => bcrypt(\Illuminate\Support\Str::random(16)),
            ]
        );

        $project = Project::create([
            'client_id'    => $client->id,
            'title'        => 'Project from Quote #' . $quote->id,
            'service_type' => implode(', ', $quote->services ?? []),
            'description'  => $quote->description,
            'status'       => 'pending',
            'progress'     => 0,
        ]);

        $quote->update(['status' => 'converted']);

        return redirect()->route('admin.projects.show', $project)
            ->with('success', 'Quote converted to project successfully.');
    }

    public function reply(Request $request, Quote $quote)
    {
        $request->validate(['message' => 'required|string|max:3000']);

        try {
            \Illuminate\Support\Facades\Mail::raw($request->message, function ($mail) use ($quote) {
                $mail->to($quote->email, $quote->name)
                     ->subject('Re: Your Quote Request - ' . config('app.name'));
            });
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'The reply could not be sent. Check the mail settings and try again.');
        }

        $quote->update(['status' => 'reviewed']);

        return back()->with('success', 'Reply sent to ' . $quote->email);
    }

    public function destroy(Quote $quote)
    {
        $quote->delete();
        return redirect()->route('admin.quotes.index')->with('success', 'Quote deleted.');
    }
}
