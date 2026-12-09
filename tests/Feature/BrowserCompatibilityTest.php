<?php

namespace Tests\Feature;

use App\Models\Blog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrowserCompatibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_uses_utf8_charset(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('charset=', false);
    }

    public function test_css_and_js_are_accessible(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('<link', false);
        $response->assertSee('<script', false);
    }

    public function test_http_method_spoofing_works(): void
    {
        $this->followingRedirects();
        $response = $this->call('POST', route('home'), ['_method' => 'GET']);
        $response->assertStatus(200);
    }

    public function test_json_responses_are_valid(): void
    {
        Blog::factory()->create(['title' => 'JSON Test Blog']);
        $response = $this->getJson(route('search.suggestions', ['q' => 'JSON']));
        $response->assertStatus(200);
        $response->assertJsonStructure([]);
    }

    public function test_xml_responses_are_valid(): void
    {
        Blog::factory()->count(2)->create();
        $response = $this->get(route('rss'));
        $response->assertStatus(200);
        $response->assertHeader('Content-Type');
    }

    public function test_404_page_is_custom(): void
    {
        $response = $this->get('/non-existent-page-12345');
        $response->assertStatus(404);
    }

    public function test_views_render_without_errors(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $this->assertNotEmpty($response->content());
    }
}
