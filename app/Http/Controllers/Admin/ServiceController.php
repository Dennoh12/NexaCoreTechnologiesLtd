<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('order')->paginate(20);
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'icon'              => 'required|string|max:100',
            'title'             => 'required|string|max:255',
            'short_description' => 'required|string|max:300',
            'description'       => 'required|string',
            'features'          => 'nullable|string',
            'is_active'         => 'boolean',
        ]);

        $order = Service::max('order') + 1;

        Service::create([
            'icon'              => $request->icon,
            'title'             => $request->title,
            'short_description' => $request->short_description,
            'description'       => $request->description,
            'features'          => $request->features ? array_map('trim', explode("\n", $request->features)) : null,
            'is_active'         => $request->boolean('is_active', true),
            'order'             => $order,
        ]);

        return redirect()->route('admin.services.index')->with('success', 'Service added.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'icon'              => 'required|string|max:100',
            'title'             => 'required|string|max:255',
            'short_description' => 'required|string|max:300',
            'description'       => 'required|string',
        ]);

        $service->update([
            'icon'              => $request->icon,
            'title'             => $request->title,
            'short_description' => $request->short_description,
            'description'       => $request->description,
            'features'          => $request->features ? array_map('trim', explode("\n", $request->features)) : null,
            'is_active'         => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Service updated.');
    }

    public function toggle(Service $service)
    {
        $service->update(['is_active' => !$service->is_active]);
        return back()->with('success', 'Service status toggled.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Service deleted.');
    }
}
