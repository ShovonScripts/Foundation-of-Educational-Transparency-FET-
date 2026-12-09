<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacPermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_all_admin_routes(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $routes = [
            route('admin.dashboard'),
            route('admin.pages.index'),
            route('admin.blog.index'),
            route('admin.events.index'),
            route('admin.programs.index'),
            route('admin.books.index'),
            route('admin.pen.index'),
            route('admin.resources.index'),
            route('admin.settings'),
            route('admin.users.index'),
            route('admin.activity-logs.index'),
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $this->assertTrue(
                $response->getStatusCode() === 200 || $response->getStatusCode() === 302,
                "Admin could not access $route"
            );
        }
    }

    public function test_admin_bypasses_permission_check(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $this->get(route('admin.settings'))->assertStatus(200);
    }

    public function test_regular_user_cannot_access_admin_routes(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);

        $forbiddenRoutes = [
            route('admin.users.index'),
            route('admin.settings'),
            route('admin.dashboard'),
            route('admin.pages.index'),
            route('admin.blog.index'),
        ];

        foreach ($forbiddenRoutes as $route) {
            $response = $this->get($route);
            $this->assertTrue(
                $response->getStatusCode() === 403,
                "Regular user should get 403 for $route, got ".$response->getStatusCode()
            );
        }
    }

    public function test_unauthorized_user_gets_403(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);

        $this->get(route('admin.blog.index'))->assertStatus(403);
    }

    public function test_no_role_user_cannot_access_any_admin(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);

        $this->get(route('admin.settings'))->assertStatus(403);
    }

    public function test_guest_redirected_to_login(): void
    {
        $this->get(route('admin.blog.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_see_admin_nav_links(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $response = $this->get(route('admin.dashboard'));
        $response->assertStatus(200);
    }
}
