<?php

namespace Tests\Feature\Admin;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TestimonialManagementTest extends TestCase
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
        Testimonial::factory()->count(3)->create();
        $this->get(route('admin.testimonials.index'))->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->get(route('admin.testimonials.create'))->assertStatus(200);
    }

    public function test_store(): void
    {
        $this->post(route('admin.testimonials.store'), [
            'name' => 'John Doe',
            'designation' => 'CEO',
            'organization' => 'Acme Inc',
            'quote' => 'Great organization!',
            'status' => 'published',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('testimonials', ['name' => 'John Doe']);
    }

    public function test_edit_loads(): void
    {
        $testimonial = Testimonial::factory()->create();
        $this->get(route('admin.testimonials.edit', $testimonial))->assertStatus(200);
    }

    public function test_update(): void
    {
        $testimonial = Testimonial::factory()->create();
        $this->put(route('admin.testimonials.update', $testimonial), [
            'name' => 'Jane Doe',
            'quote' => 'Amazing work!',
            'status' => 'published',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('testimonials', ['name' => 'Jane Doe']);
    }

    public function test_delete(): void
    {
        $testimonial = Testimonial::factory()->create();
        $this->delete(route('admin.testimonials.destroy', $testimonial))->assertRedirect();
        $this->assertSoftDeleted($testimonial);
    }

    public function test_bulk_publish(): void
    {
        $testimonials = Testimonial::factory()->count(3)->create(['status' => 'draft']);
        $this->post(route('admin.testimonials.bulk-publish'), ['ids' => $testimonials->pluck('id')->toArray()])
            ->assertRedirect();
        $this->assertDatabaseHas('testimonials', ['id' => $testimonials[0]->id, 'status' => 'published']);
    }

    public function test_preview(): void
    {
        $testimonial = Testimonial::factory()->create();
        $this->get(route('admin.testimonials.preview', $testimonial))->assertStatus(200);
    }
}
