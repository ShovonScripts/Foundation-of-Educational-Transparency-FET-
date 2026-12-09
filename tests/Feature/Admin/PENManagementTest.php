<?php

namespace Tests\Feature\Admin;

use App\Models\PenArticle;
use App\Models\PenCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PENManagementTest extends TestCase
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
        PenArticle::factory()->count(3)->create();
        $this->get(route('admin.pen.index'))->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->get(route('admin.pen.create'))->assertStatus(200);
    }

    public function test_store(): void
    {
        $category = PenCategory::factory()->create();
        $this->post(route('admin.pen.store'), [
            'title' => 'Test PEN Article',
            'content' => 'Article content',
            'excerpt' => 'Short excerpt',
            'pen_category_id' => $category->id,
            'status' => 'published',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('pen_articles', ['title' => 'Test PEN Article']);
    }

    public function test_edit_loads(): void
    {
        $article = PenArticle::factory()->create();
        $this->get(route('admin.pen.edit', $article))->assertStatus(200);
    }

    public function test_update(): void
    {
        $article = PenArticle::factory()->create();
        $this->put(route('admin.pen.update', $article), [
            'title' => 'Updated PEN Article',
            'content' => 'Updated content',
            'status' => 'published',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('pen_articles', ['title' => 'Updated PEN Article']);
    }

    public function test_delete(): void
    {
        $article = PenArticle::factory()->create();
        $this->delete(route('admin.pen.destroy', $article))->assertRedirect();
        $this->assertSoftDeleted($article);
    }

    public function test_category_index_loads(): void
    {
        PenCategory::factory()->count(3)->create();
        $this->get(route('admin.pen-categories.index'))->assertStatus(200);
    }

    public function test_category_store(): void
    {
        $this->post(route('admin.pen-categories.store'), ['name' => 'New PEN Category', 'status' => 'active'])
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('pen_categories', ['name' => 'New PEN Category']);
    }
}
