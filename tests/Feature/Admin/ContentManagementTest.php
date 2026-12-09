<?php

namespace Tests\Feature\Admin;

use App\Models\Blog;
use App\Models\Book;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\Faq;
use App\Models\FetNews;
use App\Models\GalleryAlbum;
use App\Models\NewsletterSubscriber;
use App\Models\Page;
use App\Models\Partner;
use App\Models\PenArticle;
use App\Models\Program;
use App\Models\Resource;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($this->admin);
    }

    public function test_factories_create_records(): void
    {
        $this->assertInstanceOf(Blog::class, Blog::factory()->create());
        $this->assertInstanceOf(Event::class, Event::factory()->create());
        $this->assertInstanceOf(Page::class, Page::factory()->create());
        $this->assertInstanceOf(Program::class, Program::factory()->create());
        $this->assertInstanceOf(Book::class, Book::factory()->create());
        $this->assertInstanceOf(PenArticle::class, PenArticle::factory()->create());
        $this->assertInstanceOf(Resource::class, Resource::factory()->create());
        $this->assertInstanceOf(GalleryAlbum::class, GalleryAlbum::factory()->create());
        $this->assertInstanceOf(FetNews::class, FetNews::factory()->create());
        $this->assertInstanceOf(Partner::class, Partner::factory()->create());
        $this->assertInstanceOf(Testimonial::class, Testimonial::factory()->create());
        $this->assertInstanceOf(Faq::class, Faq::factory()->create());
        $this->assertInstanceOf(ContactMessage::class, ContactMessage::factory()->create());
        $this->assertInstanceOf(NewsletterSubscriber::class, NewsletterSubscriber::factory()->create());
    }

    public function test_contact_index_loads(): void
    {
        ContactMessage::factory()->count(3)->create();
        $response = $this->get(route('admin.contacts.index'));
        $response->assertStatus(200);
    }

    public function test_newsletter_index_loads(): void
    {
        NewsletterSubscriber::factory()->count(3)->create();
        $response = $this->get(route('admin.newsletter.index'));
        $response->assertStatus(200);
    }
}
