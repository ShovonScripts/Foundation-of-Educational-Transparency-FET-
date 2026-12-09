<?php

namespace Tests\Feature\Admin;

use App\Models\FetNews;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($this->admin);
    }

    public function test_index_loads(): void
    {
        FetNews::factory()->count(3)->create();
        $this->get(route('admin.news.index'))->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->get(route('admin.news.create'))->assertStatus(200);
    }

    public function test_store(): void
    {
        $this->post(route('admin.news.store'), [
            'title' => 'Test News',
            'content' => 'News content',
            'news_source' => 'Test Source',
            'status' => 'published',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('fet_news', ['title' => 'Test News']);
    }

    public function test_edit_loads(): void
    {
        $news = FetNews::factory()->create();
        $this->get(route('admin.news.edit', $news))->assertStatus(200);
    }

    public function test_update(): void
    {
        $news = FetNews::factory()->create();
        $this->put(route('admin.news.update', $news), [
            'title' => 'Updated News',
            'content' => 'Updated content',
            'news_source' => 'Updated Source',
            'status' => 'published',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('fet_news', ['title' => 'Updated News']);
    }

    public function test_delete(): void
    {
        $news = FetNews::factory()->create();
        $this->delete(route('admin.news.destroy', $news))->assertRedirect();
        $this->assertSoftDeleted($news);
    }

    public function test_bulk_feature(): void
    {
        $news = FetNews::factory()->count(3)->create(['featured' => false]);
        $this->post(route('admin.news.bulk-feature'), ['ids' => $news->pluck('id')->toArray()])
            ->assertRedirect();
        $this->assertDatabaseHas('fet_news', ['id' => $news[0]->id, 'featured' => 1]);
    }

    public function test_preview(): void
    {
        $news = FetNews::factory()->create();
        $this->get(route('admin.news.preview', $news))->assertStatus(200);
    }

    public function test_duplicate(): void
    {
        $news = FetNews::factory()->create();
        $this->post(route('admin.news.duplicate', $news))->assertRedirect();
        $this->assertDatabaseHas('fet_news', ['title' => 'Copy of '.$news->title]);
    }
}
