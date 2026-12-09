<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Services\ActivityLogService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class RefreshSitemapJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public int $timeout = 120;

    public function __construct() {}

    public function handle(ActivityLogService $logger): void
    {
        Cache::forget('sitemap_xml');

        $logger->log('sitemap_refresh', 'refreshed', null, 'Sitemap cache cleared');
    }
}
