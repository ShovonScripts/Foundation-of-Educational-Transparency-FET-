<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Services\ActivityLogService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class RefreshCacheJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public int $timeout = 120;

    protected array $keys = [];

    public function __construct(?array $keys = null)
    {
        $this->keys = $keys ?? [
            'fet_settings_all',
            'homepage_data',
            'rss_feed',
            'sitemap_xml',
        ];
    }

    public function handle(ActivityLogService $logger): void
    {
        foreach ($this->keys as $key) {
            Cache::forget($key);
        }

        $logger->log('cache_refresh', 'refreshed', null, 'Cache keys cleared: '.implode(', ', $this->keys), null, [
            'keys' => $this->keys,
        ]);
    }
}
