<?php

namespace Tests\Feature\Admin;

use App\Models\GalleryAlbum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GalleryManagementTest extends TestCase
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
        GalleryAlbum::factory()->count(3)->create();
        $this->get(route('admin.gallery.index'))->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->get(route('admin.gallery.create'))->assertStatus(200);
    }

    public function test_store(): void
    {
        $this->post(route('admin.gallery.store'), [
            'title' => 'Test Album',
            'description' => 'Album description',
            'status' => 'published',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('gallery_albums', ['title' => 'Test Album']);
    }

    public function test_edit_loads(): void
    {
        $album = GalleryAlbum::factory()->create();
        $this->get(route('admin.gallery.edit', $album))->assertStatus(200);
    }

    public function test_update(): void
    {
        $album = GalleryAlbum::factory()->create();
        $this->put(route('admin.gallery.update', $album), [
            'title' => 'Updated Album',
            'status' => 'published',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('gallery_albums', ['title' => 'Updated Album']);
    }

    public function test_delete(): void
    {
        $album = GalleryAlbum::factory()->create();
        $this->delete(route('admin.gallery.destroy', $album))->assertRedirect();
        $this->assertSoftDeleted($album);
    }

    public function test_bulk_feature(): void
    {
        $albums = GalleryAlbum::factory()->count(3)->create(['featured' => false]);
        $this->post(route('admin.gallery.bulk-feature'), ['ids' => $albums->pluck('id')->toArray()])
            ->assertRedirect();
        $this->assertDatabaseHas('gallery_albums', ['id' => $albums[0]->id, 'featured' => 1]);
    }

    public function test_preview(): void
    {
        $album = GalleryAlbum::factory()->create();
        $this->get(route('admin.gallery.preview', $album))->assertStatus(200);
    }

    public function test_duplicate(): void
    {
        $album = GalleryAlbum::factory()->create();
        $this->post(route('admin.gallery.duplicate', $album))->assertRedirect();
        $this->assertDatabaseHas('gallery_albums', ['title' => 'Copy of '.$album->title]);
    }
}
