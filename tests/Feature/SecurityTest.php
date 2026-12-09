<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_is_hashed(): void
    {
        $user = User::factory()->create(['password' => 'plain-text']);

        $this->assertNotEquals('plain-text', $user->password);
        $this->assertStringStartsWith('$2y$', $user->password);
    }

    public function test_application_has_security_headers_middleware(): void
    {
        $response = $this->get(route('home'));
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_contact_form_has_validation(): void
    {
        $response = $this->withoutMiddleware()
            ->post(route('contact.store'), []);

        $response->assertStatus(302);
    }
}
