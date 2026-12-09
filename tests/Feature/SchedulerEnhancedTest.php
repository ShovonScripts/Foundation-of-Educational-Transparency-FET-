<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Tests\TestCase;

class SchedulerEnhancedTest extends TestCase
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
    }

    public function test_prune_activity_logs_command_runs_successfully(): void
    {
        $exitCode = Artisan::call('app:prune-activity-logs', ['--days' => 90]);
        $this->assertEquals(0, $exitCode);
    }

    public function test_schedule_has_publish_job(): void
    {
        $events = Schedule::events();
        $publishEvents = array_filter($events, fn ($e) => str_contains($e->description ?? '', 'publish-scheduled'));
        $this->assertNotEmpty($publishEvents);
    }

    public function test_schedule_has_sitemap_refresh(): void
    {
        $events = Schedule::events();
        $sitemapEvents = array_filter($events, fn ($e) => str_contains($e->description ?? '', 'refresh-sitemap'));
        $this->assertNotEmpty($sitemapEvents);
    }

    public function test_schedule_has_search_suggestions(): void
    {
        $events = Schedule::events();
        $searchEvents = array_filter($events, fn ($e) => str_contains($e->description ?? '', 'refresh-search-suggestions'));
        $this->assertNotEmpty($searchEvents);
    }

    public function test_schedule_has_log_pruning(): void
    {
        $events = Schedule::events();
        $pruneEvents = array_filter($events, fn ($e) => str_contains($e->description ?? '', 'prune-activity-logs'));
        $this->assertNotEmpty($pruneEvents);
    }

    public function test_schedule_has_cache_clear(): void
    {
        $events = Schedule::events();
        $cacheEvents = array_filter($events, fn ($e) => str_contains($e->description ?? '', 'clear-expired-caches'));
        $this->assertNotEmpty($cacheEvents);
    }

    public function test_schedule_has_queue_retry(): void
    {
        $events = Schedule::events();
        $retryEvents = array_filter($events, fn ($e) => str_contains($e->description ?? '', 'retry-failed-jobs'));
        $this->assertNotEmpty($retryEvents);
    }

    public function test_schedule_has_queue_flush(): void
    {
        $events = Schedule::events();
        $flushEvents = array_filter($events, fn ($e) => str_contains($e->description ?? '', 'flush-old-failed'));
        $this->assertNotEmpty($flushEvents);
    }
}
