<?php

namespace Tests\Feature\Admin;

use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageManagementTest extends TestCase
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
        Page::factory()->count(3)->create();
        $response = $this->get(route('admin.pages.index'));
        $response->assertStatus(200);
    }

    public function test_create_page_loads(): void
    {
        $response = $this->get(route('admin.pages.create'));
        $response->assertStatus(200);
    }

    public function test_store_page(): void
    {
        $response = $this->post(route('admin.pages.store'), [
            'title' => 'Test Page',
            'content' => 'Page content here',
            'template' => 'default',
            'status' => 'published',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();
        $this->assertDatabaseHas('pages', ['title' => 'Test Page']);
    }

    public function test_edit_page_loads(): void
    {
        $page = Page::factory()->create();
        $response = $this->get(route('admin.pages.edit', $page));
        $response->assertStatus(200);
    }

    public function test_update_page(): void
    {
        $page = Page::factory()->create();
        $response = $this->put(route('admin.pages.update', $page), [
            'title' => 'Updated Title',
            'content' => 'Updated content',
            'template' => 'default',
            'status' => 'published',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();
        $this->assertDatabaseHas('pages', ['title' => 'Updated Title']);
    }

    public function test_delete_page(): void
    {
        $page = Page::factory()->create();
        $response = $this->delete(route('admin.pages.destroy', $page));

        $response->assertRedirect();
        $this->assertSoftDeleted($page);
    }

    public function test_bulk_publish_pages(): void
    {
        $pages = Page::factory()->count(3)->create(['status' => 'draft']);
        $response = $this->post(route('admin.pages.bulk-publish'), [
            'ids' => $pages->pluck('id')->toArray(),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('pages', ['id' => $pages[0]->id, 'status' => 'published']);
    }

    public function test_bulk_archive_pages(): void
    {
        $pages = Page::factory()->count(3)->create();
        $response = $this->post(route('admin.pages.bulk-archive'), [
            'ids' => $pages->pluck('id')->toArray(),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('pages', ['id' => $pages[0]->id, 'status' => 'archived']);
    }

    public function test_bulk_delete_pages(): void
    {
        $pages = Page::factory()->count(3)->create();
        $response = $this->post(route('admin.pages.bulk-delete'), [
            'ids' => $pages->pluck('id')->toArray(),
        ]);

        $response->assertRedirect();
        $this->assertSoftDeleted($pages[0]);
    }

    public function test_preview_page(): void
    {
        $page = Page::factory()->create();
        $response = $this->get(route('admin.pages.preview', $page));
        $response->assertStatus(200);
    }

    public function test_duplicate_page(): void
    {
        $page = Page::factory()->create();
        $response = $this->post(route('admin.pages.duplicate', $page));

        $response->assertRedirect();
        $this->assertDatabaseHas('pages', ['title' => 'Copy of '.$page->title]);
    }
}
