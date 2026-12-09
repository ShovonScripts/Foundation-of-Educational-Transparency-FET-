<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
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
        User::factory()->count(3)->create();
        $this->get(route('admin.users.index'))->assertStatus(200);
    }

    public function test_create_loads(): void
    {
        $this->get(route('admin.users.create'))->assertStatus(200);
    }

    public function test_store(): void
    {
        $this->post(route('admin.users.store'), [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'password' => 'u7K#9mP$2xR!',
            'password_confirmation' => 'u7K#9mP$2xR!',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('users', ['email' => 'newuser@example.com']);
    }

    public function test_edit_loads(): void
    {
        $user = User::factory()->create();
        $this->get(route('admin.users.edit', $user))->assertStatus(200);
    }

    public function test_update(): void
    {
        $user = User::factory()->create();
        $this->put(route('admin.users.update', $user), [
            'name' => 'Updated User',
            'email' => 'updated@example.com',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('users', ['email' => 'updated@example.com']);
    }

    public function test_show(): void
    {
        $user = User::factory()->create();
        $this->get(route('admin.users.show', $user))->assertStatus(200);
    }

    public function test_delete(): void
    {
        $user = User::factory()->create();
        $this->delete(route('admin.users.destroy', $user))->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_cannot_delete_self(): void
    {
        $this->delete(route('admin.users.destroy', $this->admin))->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }
}
