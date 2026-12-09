<?php

namespace Tests\Feature\Admin;

use App\Models\Partner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PartnerManagementTest extends TestCase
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
        Partner::factory()->count(3)->create();
        $this->get(route('admin.partners.index'))->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->get(route('admin.partners.create'))->assertStatus(200);
    }

    public function test_store(): void
    {
        $this->post(route('admin.partners.store'), [
            'name' => 'Test Partner',
            'website_url' => 'https://partner.com',
            'type' => 'partner',
            'status' => 'active',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('partners', ['name' => 'Test Partner']);
    }

    public function test_edit_loads(): void
    {
        $partner = Partner::factory()->create();
        $this->get(route('admin.partners.edit', $partner))->assertStatus(200);
    }

    public function test_update(): void
    {
        $partner = Partner::factory()->create();
        $this->put(route('admin.partners.update', $partner), [
            'name' => 'Updated Partner',
            'type' => 'partner',
            'status' => 'active',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('partners', ['name' => 'Updated Partner']);
    }

    public function test_delete(): void
    {
        $partner = Partner::factory()->create();
        $this->delete(route('admin.partners.destroy', $partner))->assertRedirect();
        $this->assertSoftDeleted($partner);
    }

    public function test_bulk_activate(): void
    {
        $partners = Partner::factory()->count(3)->create(['status' => 'inactive']);
        $this->post(route('admin.partners.bulk-activate'), ['ids' => $partners->pluck('id')->toArray()])
            ->assertRedirect();
        $this->assertDatabaseHas('partners', ['id' => $partners[0]->id, 'status' => 'active']);
    }
}
