<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\PortfolioItem;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index()
    {
        $xml = Cache::remember('sitemap.xml', now()->addHour(), function () {
            $urls = collect([
                ['loc' => route('home'),      'priority' => '1.0'],
                ['loc' => route('about'),     'priority' => '0.8'],
                ['loc' => route('services'),  'priority' => '0.9'],
                ['loc' => route('portfolio'), 'priority' => '0.8'],
                ['loc' => route('blog'),      'priority' => '0.8'],
                ['loc' => route('contact'),   'priority' => '0.7'],
                ['loc' => route('quote'),     'priority' => '0.7'],
            ]);

            BlogPost::where('status', 'published')->latest('updated_at')->get(['slug', 'updated_at'])
                ->each(fn ($post) => $urls->push([
                    'loc'      => route('blog.show', $post->slug),
                    'lastmod'  => $post->updated_at?->toAtomString(),
                    'priority' => '0.6',
                ]));

            PortfolioItem::latest('updated_at')->get(['id', 'updated_at'])
                ->each(fn ($item) => $urls->push([
                    'loc'      => route('portfolio.show', $item->id),
                    'lastmod'  => $item->updated_at?->toAtomString(),
                    'priority' => '0.5',
                ]));

            return view('sitemap', ['urls' => $urls])->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
