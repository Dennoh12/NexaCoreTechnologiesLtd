<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    public function index(Request $request)
    {
        $query = PortfolioItem::query();
        if ($request->filled('category')) $query->where('category', $request->category);
        $items      = $query->latest()->paginate(15);
        $categories = PortfolioItem::distinct()->pluck('category');
        return view('admin.portfolio.index', compact('items', 'categories'));
    }

    public function create()
    {
        return view('admin.portfolio.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'           => 'required|string|max:255',
            'category'        => 'required|string|max:100',
            'client_name'     => 'nullable|string|max:255',
            'description'     => 'required|string',
            'technologies'    => 'nullable|string',
            'live_url'        => 'nullable|url',
            'completion_date' => 'nullable|date',
            'is_featured'     => 'boolean',
            'thumbnail'       => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('portfolio', 'public');
        }

        $validated['technologies'] = $request->technologies
            ? array_map('trim', explode(',', $request->technologies))
            : null;

        $validated['is_featured'] = $request->boolean('is_featured');

        PortfolioItem::create($validated);
        return redirect()->route('admin.portfolio.index')->with('success', 'Portfolio item added.');
    }

    public function edit(PortfolioItem $portfolio)
    {
        return view('admin.portfolio.edit', compact('portfolio'));
    }

    public function update(Request $request, PortfolioItem $portfolio)
    {
        $request->validate([
            'title'           => 'required|string|max:255',
            'category'        => 'required|string|max:100',
            'description'     => 'required|string',
            'thumbnail'       => 'nullable|image|max:5120',
        ]);

        $data = $request->except(['thumbnail', '_token', '_method']);
        $data['technologies'] = $request->technologies
            ? array_map('trim', explode(',', $request->technologies))
            : null;
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('thumbnail')) {
            if ($portfolio->thumbnail) Storage::disk('public')->delete($portfolio->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail')->store('portfolio', 'public');
        }

        $portfolio->update($data);
        return back()->with('success', 'Portfolio item updated.');
    }

    public function destroy(PortfolioItem $portfolio)
    {
        if ($portfolio->thumbnail) Storage::disk('public')->delete($portfolio->thumbnail);
        $portfolio->delete();
        return redirect()->route('admin.portfolio.index')->with('success', 'Portfolio item deleted.');
    }
}
