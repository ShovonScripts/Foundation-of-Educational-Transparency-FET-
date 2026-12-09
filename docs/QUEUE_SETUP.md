# Queue Setup Guide

## Overview

The application uses Laravel's queue system for asynchronous task processing. The default driver is `database`.

## Jobs

| Job | Trigger | Purpose |
|---|---|---|
| `ProcessImageJob` | Media upload | Resize images, generate WebP variants |
| `SendContactNotificationJob` | Contact form | Notify admin of new messages |
| `SendNewsletterEmailJob` | Newsletter | Send newsletter emails to subscribers |
| `RefreshSitemapJob` | Schedule | Regenerate sitemap XML |
| `RefreshSearchSuggestionsJob` | Schedule | Rebuild search suggestions index |
| `RefreshCacheJob` | Content changes | Clear related cache entries |
| `PublishScheduledContentJob` | Minute schedule | Publish scheduled content |

## Configuration

### Database Driver (Default)

```bash
# Run the queue worker
php artisan queue:work
```

### Redis Driver (Recommended for Production)

Set `QUEUE_CONNECTION=redis` in `.env`.

### Supervisor Configuration (Production)

```ini
[program:fet-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/fet/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/fet/storage/logs/queue-worker.log
stopwaitsecs=3600
```

## Managing Failed Jobs

```bash
# View failed jobs
php artisan queue:failed

# Retry all failed
php artisan queue:retry --all

# Retry specific
php artisan queue:retry <id>

# Flush old failed (weekly via scheduler)
php artisan queue:flush
```

## Monitoring

- Failed jobs are stored in the `failed_jobs` table
- Scheduler retries failed jobs every 6 hours
- Check `storage/logs/laravel.log` for queue errors
