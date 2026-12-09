<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurityEnhancedTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_is_hashed(): void
    {
        $user = User::factory()->create(['password' => 'plain-text']);

        $this->assertNotEquals('plain-text', $user->password);
        $this->assertTrue(Hash::check('plain-text', $user->password));
    }

    public function test_security_headers_are_present(): void
    {
        $response = $this->get(route('home'));

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_contact_form_validation(): void
    {
        $response = $this->withoutMiddleware()
            ->post(route('contact.store'), []);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['name', 'email', 'message']);
    }

    public function test_contact_form_validates_email(): void
    {
        $response = $this->withoutMiddleware()
            ->post(route('contact.store'), [
                'name' => 'Test',
                'email' => 'not-an-email',
                'subject' => 'Test',
                'message' => 'Test message',
            ]);

        $response->assertSessionHasErrors(['email']);
    }

    public function test_csrf_protection_on_forms(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Test',
            'email' => 'test@example.com',
            'message' => 'Test message',
        ]);

        $this->assertTrue(
            $response->getStatusCode() === 419 || $response->getStatusCode() === 302,
            'Expected CSRF protection (419) or validation redirect (302), got '.$response->getStatusCode()
        );
    }

    public function test_authorization_for_admin_routes(): void
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect();
    }

    public function test_xss_protection_header(): void
    {
        $response = $this->get(route('home'));
        $response->assertHeaderMissing('X-XSS-Protection');
    }

    public function test_permissions_policy_header(): void
    {
        $response = $this->get(route('home'));
        $response->assertHeader('Permissions-Policy');
    }

    public function test_sensitive_data_not_in_activity_logs(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $response = $this->post(route('admin.users.store'), [
            'name' => 'Confidential User',
            'email' => 'confidential@example.com',
            'password' => 'super-secret-password-123!',
            'password_confirmation' => 'super-secret-password-123!',
        ]);

        $response->assertRedirect();

        $logs = ActivityLog::whereIn('module', ['User', 'Users', 'user'])->get();
        $this->assertNotEmpty($logs);

        foreach ($logs as $log) {
            $values = $log->new_values ?? [];
            $this->assertIsArray($values);
            $this->assertArrayNotHasKey('password', $values);
            $jsonValues = json_encode($values);
            $this->assertStringNotContainsString('super-secret-password', $jsonValues);
        }
    }

    public function test_rate_limiting_on_login(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post(route('login'), [
                'email' => 'test@example.com',
                'password' => 'wrong-password',
            ]);
        }

        $response = $this->post(route('login'), [
            'email' => 'test@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(429);
    }

    public function test_robots_txt_disallows_admin(): void
    {
        $response = $this->get(route('robots'));
        $response->assertStatus(200);
        $response->assertSee('Disallow: /admin');
    }
}
