<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageTitlesTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_pages_render_correct_titles_and_noindex(): void
    {
        $user = User::factory()->unverified()->create();

        $publicChecks = [
            ['/login', 'Sign In - FET'],
            ['/register', 'Create Account - FET'],
            ['/forgot-password', 'Forgot Password - FET'],
            ['/reset-password/some-token', 'Reset Password - FET'],
        ];

        foreach ($publicChecks as [$url, $title]) {
            $this->get($url)
                ->assertOk()
                ->assertSee("<title>{$title}</title>", false)
                ->assertSee('name="robots" content="noindex, nofollow"', false)
                ->assertSee('name="description"', false);
        }

        $authChecks = [
            ['/verify-email', 'Verify Email - FET'],
            ['/confirm-password', 'Confirm Password - FET'],
            ['/profile', 'My Profile - FET'],
        ];

        foreach ($authChecks as [$url, $title]) {
            $this->actingAs($user)
                ->get($url)
                ->assertOk()
                ->assertSee("<title>{$title}</title>", false)
                ->assertSee('name="robots" content="noindex, nofollow"', false)
                ->assertSee('name="description"', false);
        }
    }

    public function test_privacy_and_terms_render_correct_titles_and_meta(): void
    {
        $this->get('/privacy')
            ->assertOk()
            ->assertSee('<title>Privacy Policy - FET</title>', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('name="description"', false);

        $this->get('/terms')
            ->assertOk()
            ->assertSee('<title>Terms of Service - FET</title>', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('name="description"', false);
    }
}
