<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Blog;
use App\Models\Book;
use App\Models\Event;
use App\Models\FetNews;
use App\Models\GalleryAlbum;
use App\Models\Page;
use App\Models\PenArticle;
use App\Models\Program;
use App\Models\Resource;
use App\Services\ActivityLogService;
use App\Services\NewsletterNotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class PublishScheduledContentJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public int $timeout = 300;

    protected array $models = [
        Page::class, Program::class, Event::class, Blog::class,
        PenArticle::class, Book::class, Resource::class,
        GalleryAlbum::class, FetNews::class,
    ];

    public function __construct() {}

    public function handle(ActivityLogService $logger): void
    {
        $total = 0;

        foreach ($this->models as $modelClass) {
            try {
                $now = now();

                $publishedIds = $modelClass::where('status', 'scheduled')
                    ->where('published_at', '<=', $now)
                    ->pluck('id');

                $count = $modelClass::whereIn('id', $publishedIds)
                    ->update(['status' => 'published', 'published_at' => $now]);

                if ($count > 0) {
                    $total += $count;

                    $logger->log(
                        'scheduled_published',
                        'published',
                        null,
                        "Published {$count} scheduled ".class_basename($modelClass).' items',
                        null,
                        ['model' => class_basename($modelClass), 'count' => $count]
                    );

                    $notifier = app(NewsletterNotificationService::class);

                    $modelClass::whereIn('id', $publishedIds)
                        ->get()
                        ->each(fn ($model) => $notifier->notifyNewContent($model));
                }
            } catch (\Throwable $e) {
                Log::error("Scheduled publishing failed for {$modelClass}: {$e->getMessage()}");
            }
        }

        if ($total > 0) {
            $logger->log('scheduled_publishing', 'completed', null, "Published {$total} scheduled items total", null, [
                'count' => $total,
            ]);
        }
    }
}
