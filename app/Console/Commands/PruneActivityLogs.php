<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\ActivityLog;
use Illuminate\Console\Command;

class PruneActivityLogs extends Command
{
    protected $signature = 'activitylog:prune
                            {--days=90 : Number of days to retain activity logs}';

    protected $description = 'Prune activity logs older than the specified retention period';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $cutoff = now()->subDays($days);

        $count = ActivityLog::where('created_at', '<', $cutoff)->delete();

        $this->info("Pruned {$count} activity log entries older than {$days} days.");

        return self::SUCCESS;
    }
}
