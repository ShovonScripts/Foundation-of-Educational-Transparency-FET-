<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin(): void
    {
        $response = $this->get(route('admin.blog.index'));
        $response->assertRedirect();
    }

    public function test_unauthenticated_user_cannot_access_any_admin_route(): void
    {
        $routes = [
            route('admin.dashboard'),
            route('admin.blog.index'),
            route('admin.events.index'),
            route('admin.pages.index'),
            route('admin.programs.index'),
            route('admin.books.index'),
            route('admin.pen.index'),
            route('admin.resources.index'),
            route('admin.gallery.index'),
            route('admin.news.index'),
            route('admin.partners.index'),
            route('admin.testimonials.index'),
            route('admin.faqs.index'),
            route('admin.contacts.index'),
            route('admin.newsletter.index'),
            route('admin.users.index'),
            route('admin.activity-logs.index'),
            route('admin.settings'),
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertRedirect();
        }
    }

    public function test_admin_can_access_admin_route(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $response = $this->get(route('admin.blog.index'));
        $this->assertNotEquals(401, $response->getStatusCode());
        $this->assertNotEquals(403, $response->getStatusCode());
        $this->assertNotEquals(302, $response->getStatusCode());
    }

    public function test_admin_login_route_is_accessible_to_guests(): void
    {
        $response = $this->get(route('admin.login'));
        $response->assertStatus(200);
    }

    public function test_authenticated_user_is_redirected_from_login(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $response = $this->get(route('admin.login'));
        $response->assertRedirect();
    }
}
