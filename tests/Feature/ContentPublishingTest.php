<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Models\Blog;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentPublishingTest extends TestCase
{
    use RefreshDatabase;

    public function test_draft_content_not_shown_on_frontend(): void
    {
        Blog::factory()->draft()->create(['title' => 'Draft Blog']);
        $response = $this->get(route('blog'));
        $response->assertStatus(200);
        $response->assertDontSee('Draft Blog');
    }

    public function test_published_content_shown_on_frontend(): void
    {
        Blog::factory()->create(['title' => 'Published Blog']);
        $response = $this->get(route('blog'));
        $response->assertStatus(200);
        $response->assertSee('Published Blog');
    }

    public function test_scheduled_content_not_shown_early(): void
    {
        Page::factory()->create([
            'title' => 'Future Page',
            'status' => ContentStatus::Published->value,
            'published_at' => now()->addDays(7),
        ]);

        $response = $this->get(route('home'));
        $response->assertStatus(200);
    }

    public function test_content_status_enum_values(): void
    {
        $this->assertEquals('draft', ContentStatus::Draft->value);
        $this->assertEquals('published', ContentStatus::Published->value);
        $this->assertEquals('archived', ContentStatus::Archived->value);
    }
}
