<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($this->admin);
        $this->seed(SettingsSeeder::class);
    }

    public function test_index_loads(): void
    {
        $this->get(route('admin.settings'))->assertStatus(200);
    }

    public function test_update_settings(): void
    {
        $this->post(route('admin.settings'), [
            'settings' => [
                'name' => 'FET Bangladesh',
                'short_name' => 'FET',
                'tagline' => 'Empowering Education',
            ],
        ])->assertSessionHasNoErrors()->assertRedirect();
    }

    public function test_export_settings(): void
    {
        $this->get(route('admin.settings.export'))->assertStatus(200);
    }

    public function test_reset_group_settings(): void
    {
        $this->post(route('admin.settings.reset-group'), ['group' => 'general'])
            ->assertRedirect();
    }

    public function test_reset_all_settings(): void
    {
        $this->post(route('admin.settings.reset-all'))
            ->assertRedirect();
    }

    public function test_regular_user_cannot_access_settings(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);

        $this->get(route('admin.settings'))->assertStatus(403);
    }
}
