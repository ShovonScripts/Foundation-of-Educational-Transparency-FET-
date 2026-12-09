<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Book;
use App\Models\Event;
use App\Models\FetNews;
use App\Models\GalleryAlbum;
use App\Models\PenArticle;
use App\Models\Program;
use App\Models\Resource;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_returns_200(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_about_page_loads(): void
    {
        $this->get(route('about'))->assertStatus(200);
        $this->get(route('about.mission'))->assertStatus(200);
    }

    public function test_blog_listing_loads(): void
    {
        Blog::factory()->count(3)->create();
        $this->get(route('blog'))->assertStatus(200);
    }

    public function test_events_listing_loads(): void
    {
        Event::factory()->count(3)->create();
        $this->get(route('events'))->assertStatus(200);
    }

    public function test_programs_listing_loads(): void
    {
        Program::factory()->count(3)->create();
        $this->get(route('programs'))->assertStatus(200);
    }

    public function test_books_listing_loads(): void
    {
        Book::factory()->count(3)->create();
        $this->get(route('books'))->assertStatus(200);
    }

    public function test_pen_listing_loads(): void
    {
        PenArticle::factory()->count(3)->create();
        $this->get(route('pen'))->assertStatus(200);
    }

    public function test_resources_listing_loads(): void
    {
        Resource::factory()->count(3)->create();
        $this->get(route('resources'))->assertStatus(200);
    }

    public function test_gallery_listing_loads(): void
    {
        GalleryAlbum::factory()->count(3)->create();
        $this->get(route('gallery'))->assertStatus(200);
    }

    public function test_news_listing_loads(): void
    {
        FetNews::factory()->count(3)->create();
        $this->get(route('news'))->assertStatus(200);
    }

    public function test_contact_page_loads(): void
    {
        $this->get(route('contact'))->assertStatus(200);
    }

    public function test_contact_form_submission(): void
    {
        $response = $this->withoutMiddleware()
            ->post(route('contact.store'), [
                'name' => 'Test User',
                'email' => 'test@example.com',
                'subject' => 'Test Subject',
                'message' => 'Test message body',
            ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('contact_messages', ['email' => 'test@example.com']);
    }

    public function test_search_page_loads(): void
    {
        $this->get(route('search'))->assertStatus(200);
    }

    public function test_search_with_query(): void
    {
        Blog::factory()->create(['title' => 'Unique Search Term Test']);
        $response = $this->get(route('search', ['q' => 'Unique']));
        $response->assertStatus(200);
        $response->assertSeeText('Unique Search Term Test');
    }

    public function test_search_suggestions_api(): void
    {
        Blog::factory()->create(['title' => 'Suggestion Test Article']);
        $response = $this->getJson(route('search.suggestions', ['q' => 'Suggestion']));
        $response->assertStatus(200);
        $this->assertIsArray($response->json());
    }

    public function test_sitemap_xml_returns_valid_xml(): void
    {
        $response = $this->get(route('sitemap'));
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml');
        $response->assertSee('urlset');
    }

    public function test_rss_feed_returns_valid_xml(): void
    {
        Blog::factory()->count(2)->create();
        PenArticle::factory()->count(2)->create();

        $response = $this->get(route('rss'));
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/rss+xml; charset=utf-8');
        $response->assertSee('rss');
    }

    public function test_robots_txt_route_exists(): void
    {
        $response = $this->get(route('robots'));
        $this->assertNotEquals(404, $response->getStatusCode());
    }
}
