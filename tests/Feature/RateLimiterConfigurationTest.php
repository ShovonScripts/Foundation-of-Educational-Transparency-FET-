<?php

namespace Tests\Feature;

use Tests\TestCase;

class RateLimiterConfigurationTest extends TestCase
{
    public function test_contact_search_and_register_routes_are_rate_limited(): void
    {
        $router = $this->app['router'];
        $routes = collect($router->getRoutes()->getRoutes())->filter(function ($route) {
            return in_array('POST', $route->methods(), true) && $route->uri() === 'contact';
        });

        $this->assertNotEmpty($routes);
        $this->assertContains('throttle:contact', $routes->first()->gatherMiddleware());

        $searchRoutes = collect($router->getRoutes()->getRoutes())->filter(function ($route) {
            return in_array('GET', $route->methods(), true) && in_array($route->uri(), ['search', 'search/suggestions'], true);
        });

        $this->assertCount(2, $searchRoutes);
        $this->assertTrue($searchRoutes->every(fn ($route) => in_array('throttle:search', $route->gatherMiddleware(), true)));

        $registerRoutes = collect($router->getRoutes()->getRoutes())->filter(function ($route) {
            return in_array('POST', $route->methods(), true) && $route->uri() === 'register';
        });

        $this->assertNotEmpty($registerRoutes);
        $this->assertContains('throttle:register', $registerRoutes->first()->gatherMiddleware());
    }

    public function test_login_and_admin_login_routes_are_rate_limited(): void
    {
        $router = $this->app['router'];
        $loginRoutes = collect($router->getRoutes()->getRoutes())->filter(function ($route) {
            return in_array('POST', $route->methods(), true) && $route->uri() === 'login';
        });

        $this->assertNotEmpty($loginRoutes);
        $this->assertContains('throttle:login', $loginRoutes->first()->gatherMiddleware());

        $adminLoginRoutes = collect($router->getRoutes()->getRoutes())->filter(function ($route) {
            return in_array('POST', $route->methods(), true) && $route->uri() === 'admin/login';
        });

        $this->assertNotEmpty($adminLoginRoutes);
        $this->assertContains('throttle:login', $adminLoginRoutes->first()->gatherMiddleware());
    }

    public function test_newsletter_subscribe_is_rate_limited(): void
    {
        $router = $this->app['router'];
        $newsletterRoutes = collect($router->getRoutes()->getRoutes())->filter(function ($route) {
            return in_array('POST', $route->methods(), true) && $route->uri() === 'newsletter/subscribe';
        });

        $this->assertNotEmpty($newsletterRoutes);
        $this->assertContains('throttle:newsletter', $newsletterRoutes->first()->gatherMiddleware());
    }
}
