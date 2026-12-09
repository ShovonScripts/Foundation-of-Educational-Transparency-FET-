<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\FetNews;
use App\Models\PenArticle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProtectedRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_requires_no_auth(): void
    {
        $response = $this->get(route('sitemap'));
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml');
        $response->assertSee('urlset');
    }

    public function test_rss_feed_requires_no_auth(): void
    {
        Blog::factory()->count(2)->create();
        PenArticle::factory()->count(2)->create();
        FetNews::factory()->count(2)->create();

        $response = $this->get(route('rss'));
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/rss+xml; charset=utf-8');
    }

    public function test_robots_txt_is_accessible(): void
    {
        $response = $this->get(route('robots'));
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/plain; charset=utf-8');
    }

    public function test_search_page_is_public(): void
    {
        $response = $this->get(route('search'));
        $response->assertStatus(200);
    }

    public function test_search_suggestions_api(): void
    {
        Blog::factory()->create(['title' => 'API Suggestion']);
        $response = $this->getJson(route('search.suggestions', ['q' => 'API']));
        $response->assertStatus(200);
    }
}
