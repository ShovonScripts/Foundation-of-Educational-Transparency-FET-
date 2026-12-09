<?php

namespace Tests\Feature\Admin;

use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResourceManagementTest extends TestCase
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
        Resource::factory()->count(3)->create();
        $this->get(route('admin.resources.index'))->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->get(route('admin.resources.create'))->assertStatus(200);
    }

    public function test_store(): void
    {
        $category = ResourceCategory::factory()->create();
        $this->post(route('admin.resources.store'), [
            'title' => 'Test Resource',
            'short_description' => 'Short desc',
            'description' => 'Full description',
            'file_type' => 'pdf',
            'resource_category_id' => $category->id,
            'status' => 'published',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('resources', ['title' => 'Test Resource']);
    }

    public function test_edit_loads(): void
    {
        $resource = Resource::factory()->create();
        $this->get(route('admin.resources.edit', $resource))->assertStatus(200);
    }

    public function test_update(): void
    {
        $resource = Resource::factory()->create();
        $this->put(route('admin.resources.update', $resource), [
            'title' => 'Updated Resource',
            'status' => 'published',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('resources', ['title' => 'Updated Resource']);
    }

    public function test_delete(): void
    {
        $resource = Resource::factory()->create();
        $this->delete(route('admin.resources.destroy', $resource))->assertRedirect();
        $this->assertSoftDeleted($resource);
    }

    public function test_category_index_loads(): void
    {
        ResourceCategory::factory()->count(3)->create();
        $this->get(route('admin.resource-categories.index'))->assertStatus(200);
    }

    public function test_category_store(): void
    {
        $this->post(route('admin.resource-categories.store'), ['name' => 'New Resource Category', 'status' => 'active'])
            ->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('resource_categories', ['name' => 'New Resource Category']);
    }
}
