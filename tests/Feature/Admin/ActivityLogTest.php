<?php

namespace Tests\Feature\Admin;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        ActivityLog::truncate();
        $this->admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($this->admin);
    }

    public function test_index_loads(): void
    {
        ActivityLog::factory()->count(3)->create();
        $this->get(route('admin.activity-logs.index'))->assertStatus(200);
    }

    public function test_show_loads(): void
    {
        $log = ActivityLog::factory()->create();
        $this->get(route('admin.activity-logs.show', $log))->assertStatus(200);
    }

    public function test_sensitive_data_not_logged(): void
    {
        $response = $this->post(route('admin.users.store'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect();

        $logs = ActivityLog::whereIn('module', ['User', 'Users', 'user'])->get();
        $this->assertNotEmpty($logs);

        foreach ($logs as $log) {
            $values = $log->new_values ?? [];
            $this->assertArrayNotHasKey('password', $values);
            if (is_array($values)) {
                $this->assertStringNotContainsString('secret123', json_encode($values));
            }
        }
    }

    public function test_activity_logged_on_content_create(): void
    {
        $response = $this->post(route('admin.pages.store'), [
            'title' => 'Activity Test Page',
            'content' => 'Test content',
            'template' => 'default',
            'status' => 'published',
        ]);

        $response->assertSessionHasNoErrors();

        $logs = ActivityLog::where('module', 'Page')->get();
        $this->assertTrue(
            $logs->isNotEmpty(),
            'Expected activity log for page creation'
        );
    }

    public function test_export_csv(): void
    {
        ActivityLog::factory()->count(3)->create();
        $this->post(route('admin.activity-logs.export-csv'))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    public function test_export_json(): void
    {
        ActivityLog::factory()->count(3)->create();
        $this->post(route('admin.activity-logs.export-json'))
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/json');
    }
}
