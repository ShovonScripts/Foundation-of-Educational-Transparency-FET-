<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class SchedulerTest extends TestCase
{
    use RefreshDatabase;

    public function test_scheduled_commands_are_registered(): void
    {
        $commands = Artisan::all();

        $this->assertArrayHasKey('app:cache-clear-expired', $commands);
        $this->assertArrayHasKey('app:prune-activity-logs', $commands);
    }

    public function test_cache_clear_command_runs_successfully(): void
    {
        $exitCode = Artisan::call('app:cache-clear-expired');
        $this->assertEquals(0, $exitCode);
        $this->assertStringContainsString('Done', Artisan::output());
    }

    public function test_prune_activity_logs_command_runs_successfully(): void
    {
        $exitCode = Artisan::call('app:prune-activity-logs', ['--days' => 90]);
        $this->assertEquals(0, $exitCode);
    }

    public function test_inspire_command_runs_successfully(): void
    {
        $exitCode = Artisan::call('inspire');
        $this->assertEquals(0, $exitCode);
    }
}
