<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'client');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('company_name', 'like', '%' . $request->search . '%');
            });
        }

        $clients = $query->withCount('projects')->latest()->paginate(15);
        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'phone'        => 'nullable|string|max:20',
            'company_name' => 'nullable|string|max:255',
            'password'     => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $client = User::create([
            'name'              => $request->name,
            'email'             => $request->email,
            'phone'             => $request->phone,
            'company_name'      => $request->company_name,
            'password'          => Hash::make($request->password),
            'role'              => 'client',
            'is_active'         => true,
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.clients.show', $client)->with('success', 'Client created successfully.');
    }

    public function show(User $client)
    {
        abort_unless($client->role === 'client', 404);
        $client->load(['projects', 'invoices', 'documents']);
        return view('admin.clients.show', compact('client'));
    }

    public function edit(User $client)
    {
        abort_unless($client->role === 'client', 404);
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, User $client)
    {
        abort_unless($client->role === 'client', 404);

        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email,' . $client->id,
            'phone'        => 'nullable|string|max:20',
            'company_name' => 'nullable|string|max:255',
            'is_active'    => 'nullable|boolean',
            'password'     => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $data = collect($validated)->except('password')->toArray();

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $client->update($data);
        return redirect()->route('admin.clients.show', $client)->with('success', 'Client updated successfully.');
    }

    public function toggleActive(User $client)
    {
        abort_unless($client->role === 'client', 404);
        $client->update(['is_active' => !$client->is_active]);
        $status = $client->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "Client account {$status}.");
    }

    public function destroy(User $client)
    {
        abort_unless($client->role === 'client', 404);
        $client->delete();
        return redirect()->route('admin.clients.index')->with('success', 'Client deleted.');
    }
}
