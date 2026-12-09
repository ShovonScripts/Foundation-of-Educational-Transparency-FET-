<?php

use App\Console\Commands\CacheClearExpired;
use App\Console\Commands\PruneActivityLogs;
use App\Jobs\PublishScheduledContentJob;
use App\Jobs\RefreshSearchSuggestionsJob;
use App\Jobs\RefreshSitemapJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:cache-clear-expired', function () {
    $this->call(CacheClearExpired::class);
})->purpose('Clear expired cache entries');

Artisan::command('app:prune-activity-logs {--days=90}', function () {
    $this->call(PruneActivityLogs::class, ['--days' => $this->option('days')]);
})->purpose('Prune old activity logs');

// Scheduled Tasks
Schedule::job(new PublishScheduledContentJob, 'default', 'database')
    ->everyMinute()
    ->withoutOverlapping()
    ->name('publish-scheduled')
    ->after(function () {
        Cache::forever('scheduler_last_run', now());
    });

Schedule::job(new RefreshSitemapJob, 'default', 'database')
    ->hourly()
    ->name('refresh-sitemap');

Schedule::job(new RefreshSearchSuggestionsJob, 'default', 'database')
    ->hourly()
    ->name('refresh-search-suggestions');

Schedule::command('app:prune-activity-logs --days=90')
    ->daily()
    ->withoutOverlapping()
    ->name('prune-activity-logs');

Schedule::command('app:cache-clear-expired')
    ->hourly()
    ->name('clear-expired-caches');

Schedule::command('queue:retry --all')
    ->everySixHours()
    ->name('retry-failed-jobs');

Schedule::command('queue:flush')
    ->weekly()
    ->name('flush-old-failed');
