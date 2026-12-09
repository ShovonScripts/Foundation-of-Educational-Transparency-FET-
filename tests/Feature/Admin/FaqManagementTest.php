<?php

namespace Tests\Feature\Admin;

use App\Models\Faq;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqManagementTest extends TestCase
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
        Faq::factory()->count(3)->create();
        $this->get(route('admin.faqs.index'))->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->get(route('admin.faqs.create'))->assertStatus(200);
    }

    public function test_store(): void
    {
        $this->post(route('admin.faqs.store'), [
            'question' => 'What is FET?',
            'answer' => 'Foundation for Educational Transparency.',
            'category' => 'general',
            'status' => 'active',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('faqs', ['question' => 'What is FET?']);
    }

    public function test_edit_loads(): void
    {
        $faq = Faq::factory()->create();
        $this->get(route('admin.faqs.edit', $faq))->assertStatus(200);
    }

    public function test_update(): void
    {
        $faq = Faq::factory()->create();
        $this->put(route('admin.faqs.update', $faq), [
            'question' => 'Updated question?',
            'answer' => 'Updated answer.',
            'status' => 'active',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('faqs', ['question' => 'Updated question?']);
    }

    public function test_delete(): void
    {
        $faq = Faq::factory()->create();
        $this->delete(route('admin.faqs.destroy', $faq))->assertRedirect();
        $this->assertSoftDeleted($faq);
    }

    public function test_bulk_publish(): void
    {
        $faqs = Faq::factory()->count(3)->create(['status' => 'inactive']);
        $this->post(route('admin.faqs.bulk-publish'), ['ids' => $faqs->pluck('id')->toArray()])
            ->assertRedirect();
        $this->assertDatabaseHas('faqs', ['id' => $faqs[0]->id, 'status' => 'active']);
    }

    public function test_preview(): void
    {
        $faq = Faq::factory()->create();
        $this->get(route('admin.faqs.preview', $faq))->assertStatus(200);
    }
}
