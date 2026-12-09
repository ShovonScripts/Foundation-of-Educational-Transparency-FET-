# Scheduler Setup Guide

## Overview

Laravel's scheduler manages periodic tasks. It runs every minute via cron.

## Configuration

### Cron Entry

Add to server crontab:

```bash
* * * * * cd /var/www/fet && php artisan schedule:run >> /dev/null 2>&1
```

## Scheduled Tasks

| Task | Frequency | Description |
|---|---|---|
| `PublishScheduledContentJob` | Every minute | Publishes content with scheduled publish dates |
| `RefreshSitemapJob` | Hourly | Regenerates `sitemap.xml` |
| `RefreshSearchSuggestionsJob` | Hourly | Updates search suggestion index |
| `app:cache-clear-expired` | Hourly | Clears expired cache entries |
| `app:media-clean-variants` | Daily | Removes orphaned media variant files |
| `app:prune-activity-logs` | Daily | Deletes activity logs older than 90 days |
| `queue:retry --all` | Every 6 hours | Retries all failed queue jobs |
| `queue:flush` | Weekly | Removes old failed job records |

## Verification

```bash
# List all scheduled events
php artisan schedule:list

# Test a specific command
php artisan app:prune-activity-logs --days=90

# Run scheduler once (for testing)
php artisan schedule:run
```

## Monitoring

The scheduler updates `scheduler_last_run` cache key after each publish cycle. Monitor this in the admin panel.
