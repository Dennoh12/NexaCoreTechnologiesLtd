<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\PortfolioItem;
use App\Models\Service;
use App\Models\Setting;
use App\Models\TeamMember;

class HomeController extends Controller
{
    public function index()
    {
        $services   = Service::where('is_active', true)->orderBy('order')->take(10)->get();
        $portfolio  = PortfolioItem::where('is_featured', true)->latest()->take(3)->get();
        $blogPosts  = BlogPost::where('status', 'published')
            ->with(['author', 'category'])
            ->latest('published_at')
            ->take(3)
            ->get();

        $stats = [
            'projects'     => Setting::get('stat_projects', '150+'),
            'clients'      => Setting::get('stat_clients', '80+'),
            'experience'   => Setting::get('stat_experience', '5+'),
            'technologies' => Setting::get('stat_technologies', '30+'),
        ];

        return view('public.home', compact('services', 'portfolio', 'blogPosts', 'stats'));
    }
}
