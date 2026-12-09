<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\ActivityLogService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class CacheClearExpired extends Command
{
    protected $signature = 'cache:clear-expired';

    protected $description = 'Clear expired cache entries';

    public function handle(ActivityLogService $logger): int
    {
        $this->info('Clearing expired cache entries...');

        $knownKeys = [
            'fet_settings_all',
            'rss_feed',
            'sitemap_xml',
        ];

        foreach ($knownKeys as $key) {
            Cache::forget($key);
        }

        $logger->log('expired_cache_cleared', 'cleared', null, 'Expired cache entries cleared');

        $this->info('Done.');

        return self::SUCCESS;
    }
}
