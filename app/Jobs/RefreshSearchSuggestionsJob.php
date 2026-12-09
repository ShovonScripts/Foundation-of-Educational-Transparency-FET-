<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Services\ActivityLogService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class RefreshSearchSuggestionsJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public int $timeout = 120;

    public function __construct() {}

    public function handle(ActivityLogService $logger): void
    {
        $prefix = 'search_suggestions_';
        $count = 0;

        $knownKeys = Cache::get($prefix.'_keys', []);
        foreach ($knownKeys as $key) {
            Cache::forget($prefix.$key);
            $count++;
        }
        Cache::forget($prefix.'_keys');

        $logger->log('search_suggestions_refresh', 'refreshed', null, "Cleared {$count} search suggestion cache keys", null, [
            'count' => $count,
        ]);
    }
}
