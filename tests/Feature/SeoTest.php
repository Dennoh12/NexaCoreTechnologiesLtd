<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\PortfolioItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Guards the search-engine surface of the public site: meta tags, canonical
 * URLs, structured data, robots rules, sitemap and feed.
 */
class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /** Decode every JSON-LD block on the page, failing if any is invalid JSON. */
    private function jsonLd(string $html): array
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);

        return array_map(function ($json) {
            $data = json_decode($json, true);
            $this->assertIsArray($data, 'Invalid JSON-LD: ' . $json);

            return $data;
        }, $m[1]);
    }

    private function types(array $blocks): array
    {
        $types = [];
        array_walk_recursive($blocks, function ($v, $k) use (&$types) {
            if ($k === '@type') {
                $types[] = $v;
            }
        });

        return $types;
    }

    public function test_every_public_page_has_core_meta_and_organization_schema(): void
    {
        foreach (['home', 'about', 'services', 'portfolio', 'blog', 'contact', 'quote'] as $route) {
            $html = $this->get(route($route))->assertOk()->getContent();

            $this->assertStringContainsString('<meta name="description" content="', $html, $route);
            $this->assertStringContainsString('<link rel="canonical" href="' . route($route) . '">', $html, $route);
            $this->assertStringContainsString('<meta name="robots" content="index, follow', $html, $route);
            $this->assertStringContainsString('<meta property="og:image" content="', $html, $route);
            $this->assertStringContainsString('<meta name="twitter:title"', $html, $route);
            $this->assertContains('ProfessionalService', $this->types($this->jsonLd($html)), $route);
        }
    }

    public function test_inner_pages_emit_breadcrumbs_and_services_emit_service_list(): void
    {
        $this->assertContains('BreadcrumbList', $this->types($this->jsonLd($this->get(route('about'))->getContent())));

        $types = $this->types($this->jsonLd($this->get(route('services'))->getContent()));
        $this->assertContains('ItemList', $types);
        $this->assertContains('Service', $types);
    }

    public function test_blog_post_is_marked_up_as_an_article(): void
    {
        $post = BlogPost::where('status', 'published')->firstOrFail();
        $html = $this->get(route('blog.show', $post->slug))->assertOk()->getContent();

        $this->assertStringContainsString('<meta property="og:type" content="article">', $html);
        $this->assertStringContainsString('article:published_time', $html);
        $types = $this->types($this->jsonLd($html));
        $this->assertContains('BlogPosting', $types);
        $this->assertContains('BreadcrumbList', $types);
    }

    public function test_portfolio_item_has_creative_work_schema(): void
    {
        $item = PortfolioItem::firstOrFail();
        $html = $this->get(route('portfolio.show', $item->id))->assertOk()->getContent();

        $this->assertContains('CreativeWork', $this->types($this->jsonLd($html)));
    }

    public function test_search_results_are_noindexed_and_pagination_keeps_its_canonical(): void
    {
        $this->get(route('blog', ['search' => 'cloud']))
            ->assertSee('<meta name="robots" content="noindex, follow">', false)
            ->assertSee('<link rel="canonical" href="' . route('blog') . '">', false);

        $this->get(route('blog', ['page' => 2]))
            ->assertSee('<link rel="canonical" href="' . route('blog') . '?page=2">', false);
    }

    public function test_robots_txt_blocks_private_areas_in_production_and_everything_elsewhere(): void
    {
        $this->get('/robots.txt')->assertOk()
            ->assertSee('Disallow: /')
            ->assertSee('Sitemap: ' . route('sitemap'));

        $this->app['env'] = 'production';
        $body = $this->get('/robots.txt')->assertOk()->getContent();
        $this->assertStringContainsString('Disallow: /admin', $body);
        $this->assertStringNotContainsString("Disallow: /\n", $body);
    }

    public function test_sitemap_and_feed_are_valid_xml(): void
    {
        $post = BlogPost::where('status', 'published')->firstOrFail();

        $sitemap = $this->get(route('sitemap'))->assertOk()->getContent();
        $this->assertNotFalse(simplexml_load_string($sitemap));
        $this->assertStringContainsString(route('blog.show', $post->slug), $sitemap);

        $feed = $this->get(route('blog.feed'))->assertOk()
            ->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8')
            ->getContent();
        $this->assertNotFalse(simplexml_load_string($feed));
        $this->assertStringContainsString(route('blog.show', $post->slug), $feed);
    }
}
