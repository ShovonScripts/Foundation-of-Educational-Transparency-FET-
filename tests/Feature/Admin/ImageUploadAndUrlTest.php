<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\Blog;
use App\Models\FetNews;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageUploadAndUrlTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($this->admin);
    }

    public function test_blog_supports_local_file_upload_and_external_url(): void
    {
        $file = UploadedFile::fake()->image('blog-cover.jpg', 800, 600);

        $this->post(route('admin.blog.store'), [
            'title' => 'Local Image Blog',
            'status' => 'published',
            'featured_image' => $file,
        ])->assertSessionHasNoErrors()->assertRedirect();

        $blog = Blog::where('title', 'Local Image Blog')->firstOrFail();
        $this->assertNotNull($blog->featured_image);
        $this->assertFalse(str_starts_with($blog->featured_image, 'http'));
        Storage::disk('public')->assertExists($blog->featured_image);

        $externalUrl = 'https://example.com/images/external-cover.jpg';
        $this->put(route('admin.blog.update', $blog), [
            'title' => 'External URL Blog',
            'status' => 'published',
            'featured_image' => $externalUrl,
        ])->assertSessionHasNoErrors()->assertRedirect();

        $blog->refresh();
        $this->assertSame($externalUrl, $blog->featured_image);

        $this->put(route('admin.blog.update', $blog), [
            'title' => 'Removed Image Blog',
            'status' => 'published',
            'remove_featured_image' => '1',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $blog->refresh();
        $this->assertNull($blog->featured_image);
    }

    public function test_news_supports_local_file_upload_and_external_url(): void
    {
        $file = UploadedFile::fake()->image('news-cover.png', 800, 600);

        $this->post(route('admin.news.store'), [
            'title' => 'Local News Image',
            'status' => 'published',
            'featured_image' => $file,
        ])->assertSessionHasNoErrors()->assertRedirect();

        $news = FetNews::where('title', 'Local News Image')->firstOrFail();
        $this->assertNotNull($news->featured_image);
        Storage::disk('public')->assertExists($news->featured_image);

        $externalUrl = 'https://cdn.example.com/news/photo.webp';
        $this->put(route('admin.news.update', $news), [
            'title' => 'External News Image',
            'status' => 'published',
            'featured_image' => $externalUrl,
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertSame($externalUrl, $news->fresh()->featured_image);
    }

    public function test_partner_supports_local_file_upload_and_external_url(): void
    {
        $file = UploadedFile::fake()->image('partner-logo.png', 300, 300);

        $this->post(route('admin.partners.store'), [
            'name' => 'Local Logo Partner',
            'logo' => $file,
        ])->assertSessionHasNoErrors()->assertRedirect();

        $partner = Partner::where('name', 'Local Logo Partner')->firstOrFail();
        $this->assertNotNull($partner->logo);
        Storage::disk('public')->assertExists($partner->logo);

        $externalUrl = 'https://example.com/logo.png';
        $this->put(route('admin.partners.update', $partner), [
            'name' => 'URL Logo Partner',
            'logo' => $externalUrl,
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertSame($externalUrl, $partner->fresh()->logo);
    }
}
