<?php

namespace Tests\Feature\Admin;

use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSearchTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($this->admin);
    }

    public function test_search_returns_results(): void
    {
        Page::factory()->create(['title' => 'Searchable Page Title']);
        $response = $this->get(route('admin.search', ['q' => 'Searchable']));
        $response->assertStatus(200);
    }

    public function test_search_without_query(): void
    {
        $this->get(route('admin.search'))->assertStatus(200);
    }
}
