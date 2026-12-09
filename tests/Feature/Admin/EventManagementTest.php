<?php

namespace Tests\Feature\Admin;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventManagementTest extends TestCase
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
        Event::factory()->count(3)->create();
        $this->get(route('admin.events.index'))->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->get(route('admin.events.create'))->assertStatus(200);
    }

    public function test_store(): void
    {
        $this->post(route('admin.events.store'), [
            'title' => 'Test Event',
            'short_description' => 'Short desc',
            'description' => 'Full description',
            'venue' => 'Test Venue',
            'start_date' => now()->addDays(7)->format('Y-m-d'),
            'end_date' => now()->addDays(8)->format('Y-m-d'),
            'status' => 'published',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('events', ['title' => 'Test Event']);
    }

    public function test_edit_loads(): void
    {
        $event = Event::factory()->create();
        $this->get(route('admin.events.edit', $event))->assertStatus(200);
    }

    public function test_update(): void
    {
        $event = Event::factory()->create();
        $this->put(route('admin.events.update', $event), [
            'title' => 'Updated Event',
            'short_description' => 'Updated short',
            'description' => 'Updated full',
            'venue' => 'Updated Venue',
            'start_date' => now()->addDays(7)->format('Y-m-d'),
            'end_date' => now()->addDays(8)->format('Y-m-d'),
            'status' => 'published',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('events', ['title' => 'Updated Event']);
    }

    public function test_delete(): void
    {
        $event = Event::factory()->create();
        $this->delete(route('admin.events.destroy', $event))->assertRedirect();
        $this->assertSoftDeleted($event);
    }

    public function test_bulk_feature(): void
    {
        $events = Event::factory()->count(3)->create(['featured' => false]);
        $this->post(route('admin.events.bulk-feature'), ['ids' => $events->pluck('id')->toArray()])
            ->assertRedirect();
        $this->assertDatabaseHas('events', ['id' => $events[0]->id, 'featured' => 1]);
    }

    public function test_preview(): void
    {
        $event = Event::factory()->create();
        $this->get(route('admin.events.preview', $event))->assertStatus(200);
    }

    public function test_duplicate(): void
    {
        $event = Event::factory()->create();
        $this->post(route('admin.events.duplicate', $event))->assertRedirect();
        $this->assertDatabaseHas('events', ['title' => 'Copy of '.$event->title]);
    }
}
