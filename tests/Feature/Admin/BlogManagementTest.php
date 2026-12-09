<?php

namespace Tests\Feature\Admin;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogManagementTest extends TestCase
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
        Blog::factory()->count(3)->create();
        $response = $this->get(route('admin.blog.index'));
        $response->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $response = $this->get(route('admin.blog.create'));
        $response->assertStatus(200);
    }

    public function test_store(): void
    {
        $category = BlogCategory::factory()->create();
        $response = $this->post(route('admin.blog.store'), [
            'title' => 'Test Blog Post',
            'content' => 'Blog content',
            'excerpt' => 'Short excerpt',
            'blog_category_id' => $category->id,
            'status' => 'published',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();
        $this->assertDatabaseHas('blogs', ['title' => 'Test Blog Post']);
    }

    public function test_edit_loads(): void
    {
        $blog = Blog::factory()->create();
        $response = $this->get(route('admin.blog.edit', $blog));
        $response->assertStatus(200);
    }

    public function test_update(): void
    {
        $blog = Blog::factory()->create();
        $response = $this->put(route('admin.blog.update', $blog), [
            'title' => 'Updated Blog',
            'content' => 'Updated content',
            'status' => 'published',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();
        $this->assertDatabaseHas('blogs', ['title' => 'Updated Blog']);
    }

    public function test_delete(): void
    {
        $blog = Blog::factory()->create();
        $response = $this->delete(route('admin.blog.destroy', $blog));
        $response->assertRedirect();
        $this->assertSoftDeleted($blog);
    }

    public function test_bulk_feature(): void
    {
        $blogs = Blog::factory()->count(3)->create(['featured' => false]);
        $response = $this->post(route('admin.blog.bulk-feature'), [
            'ids' => $blogs->pluck('id')->toArray(),
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('blogs', ['id' => $blogs[0]->id, 'featured' => 1]);
    }

    public function test_bulk_unfeature(): void
    {
        $blogs = Blog::factory()->count(3)->create(['featured' => true]);
        $response = $this->post(route('admin.blog.bulk-unfeature'), [
            'ids' => $blogs->pluck('id')->toArray(),
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('blogs', ['id' => $blogs[0]->id, 'featured' => 0]);
    }

    public function test_bulk_publish(): void
    {
        $blogs = Blog::factory()->count(3)->draft()->create();
        $this->post(route('admin.blog.bulk-publish'), ['ids' => $blogs->pluck('id')->toArray()])
            ->assertRedirect();
        $this->assertDatabaseHas('blogs', ['id' => $blogs[0]->id, 'status' => 'published']);
    }

    public function test_bulk_archive(): void
    {
        $blogs = Blog::factory()->count(3)->create();
        $this->post(route('admin.blog.bulk-archive'), ['ids' => $blogs->pluck('id')->toArray()])
            ->assertRedirect();
        $this->assertDatabaseHas('blogs', ['id' => $blogs[0]->id, 'status' => 'archived']);
    }

    public function test_category_index_loads(): void
    {
        BlogCategory::factory()->count(3)->create();
        $this->get(route('admin.blog-categories.index'))->assertStatus(200);
    }

    public function test_category_store(): void
    {
        $this->post(route('admin.blog-categories.store'), ['name' => 'New Category', 'status' => 'active'])
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('blog_categories', ['name' => 'New Category']);
    }

    public function test_tag_index_loads(): void
    {
        BlogTag::factory()->count(3)->create();
        $this->get(route('admin.blog-tags.index'))->assertStatus(200);
    }

    public function test_tag_store(): void
    {
        $this->post(route('admin.blog-tags.store'), ['name' => 'New Tag', 'status' => 'active'])
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('blog_tags', ['name' => 'New Tag']);
    }

    public function test_preview(): void
    {
        $blog = Blog::factory()->create();
        $this->get(route('admin.blog.preview', $blog))->assertStatus(200);
    }

    public function test_duplicate(): void
    {
        $blog = Blog::factory()->create();
        $this->post(route('admin.blog.duplicate', $blog))->assertRedirect();
        $this->assertDatabaseHas('blogs', ['title' => 'Copy of '.$blog->title]);
    }
}
