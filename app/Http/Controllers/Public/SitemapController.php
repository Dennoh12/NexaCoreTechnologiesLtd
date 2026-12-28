<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\PortfolioItem;
use App\Models\TeamMember;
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

            BlogPost::where('status', 'published')->latest('updated_at')->get(['slug', 'title', 'featured_image', 'updated_at'])
                ->each(fn ($post) => $urls->push([
                    'loc'      => route('blog.show', $post->slug),
                    'lastmod'  => $post->updated_at?->toAtomString(),
                    'priority' => '0.6',
                    'image'    => $post->featured_image ? $post->featured_image_url : null,
                ]));

            PortfolioItem::latest('updated_at')->get(['id', 'title', 'thumbnail', 'updated_at'])
                ->each(fn ($item) => $urls->push([
                    'loc'      => route('portfolio.show', $item->id),
                    'lastmod'  => $item->updated_at?->toAtomString(),
                    'priority' => '0.5',
                    'image'    => $item->thumbnail ? $item->thumbnail_url : null,
                ]));

            TeamMember::whereNotNull('slug')->orderBy('order')->get(['slug', 'photo', 'name', 'updated_at'])
                ->each(fn ($member) => $urls->push([
                    'loc'      => route('team.show', $member->slug),
                    'lastmod'  => $member->updated_at?->toAtomString(),
                    'priority' => '0.4',
                    'image'    => $member->photo ? $member->photo_url : null,
                ]));

            return view('sitemap', ['urls' => $urls])->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    /** RSS 2.0 feed of the latest published posts (linked from every public page's <head>). */
    public function feed()
    {
        $xml = Cache::remember('blog.feed', now()->addHour(), function () {
            $posts = BlogPost::where('status', 'published')->with(['author', 'category'])
                ->latest('published_at')->take(20)->get();

            return view('feed', ['posts' => $posts])->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/rss+xml; charset=UTF-8']);
    }

    /** Served dynamically so the Sitemap line follows APP_URL in every environment. */
    public function robots()
    {
        $lines = ['User-agent: *'];

        if (! app()->isProduction()) {
            // Keep staging/local copies out of search results entirely.
            $lines[] = 'Disallow: /';
        } else {
            foreach (['/admin', '/dashboard', '/home', '/login', '/register', '/forgot-password', '/reset-password', '/verify-email', '/messages'] as $path) {
                $lines[] = 'Disallow: ' . $path;
            }
        }

        $lines[] = '';
        $lines[] = 'Sitemap: ' . route('sitemap');

        return response(implode("\n", $lines) . "\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
