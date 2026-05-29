<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\PortfolioItem;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index(Request $request)
    {
        $query = PortfolioItem::query();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $items      = $query->latest()->paginate(12);
        $categories = PortfolioItem::distinct()->pluck('category')->sort()->values();

        return view('public.portfolio', compact('items', 'categories'));
    }

    public function show(int $id)
    {
        $item    = PortfolioItem::findOrFail($id);
        $related = PortfolioItem::where('category', $item->category)
            ->where('id', '!=', $item->id)
            ->take(3)
            ->get();

        return view('public.portfolio-detail', compact('item', 'related'));
    }
}
