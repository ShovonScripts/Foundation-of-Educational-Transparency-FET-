<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\SendContentPublishedNotificationJob;
use App\Models\Blog;
use App\Models\Book;
use App\Models\Event;
use App\Models\FetNews;
use App\Models\FetVideoNews;
use App\Models\GalleryAlbum;
use App\Models\NewsletterSubscriber;
use App\Models\PenArticle;
use App\Models\Program;
use App\Models\Resource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsletterNotificationService
{
    protected array $contentTypes = [
        Blog::class => [
            'type' => 'Blog Post',
            'route' => 'blog.post',
            'title' => 'title',
            'excerpt' => 'excerpt',
            'image' => 'featured_image',
        ],
        FetNews::class => [
            'type' => 'News',
            'route' => 'news.detail',
            'title' => 'title',
            'excerpt' => 'excerpt',
            'image' => 'featured_image',
        ],
        Program::class => [
            'type' => 'Program',
            'route' => 'programs.detail',
            'title' => 'title',
            'excerpt' => 'short_description',
            'image' => 'thumbnail',
        ],
        Event::class => [
            'type' => 'Event',
            'route' => 'events.detail',
            'title' => 'title',
            'excerpt' => 'short_description',
            'image' => 'thumbnail',
        ],
        Book::class => [
            'type' => 'Book',
            'route' => 'books.detail',
            'title' => 'title',
            'excerpt' => 'short_description',
            'image' => 'cover_image',
        ],
        Resource::class => [
            'type' => 'Resource',
            'route' => 'resources.detail',
            'title' => 'title',
            'excerpt' => 'short_description',
            'image' => 'thumbnail',
        ],
        GalleryAlbum::class => [
            'type' => 'Gallery Album',
            'route' => 'gallery.detail',
            'title' => 'title',
            'excerpt' => 'description',
            'image' => 'cover_image',
        ],
        PenArticle::class => [
            'type' => 'Pen Article',
            'route' => 'pen.detail',
            'title' => 'title',
            'excerpt' => 'excerpt',
            'image' => 'featured_image',
        ],
        FetVideoNews::class => [
            'type' => 'Video News',
            'route' => 'videos.show',
            'title' => 'title',
            'excerpt' => 'description',
            'image' => 'thumbnail_url',
        ],
    ];

    public function notifyNewContent(Model $content): void
    {
        try {
            $config = $this->contentTypes[$content::class] ?? null;

            if (! $config) {
                return;
            }

            if (! $this->isPublished($content)) {
                return;
            }

            $payload = $this->buildPayload($content, $config);

            NewsletterSubscriber::query()
                ->subscribed()
                ->select('id', 'email', 'name')
                ->chunk(200, function ($subscribers) use ($payload) {
                    foreach ($subscribers as $subscriber) {
                        SendContentPublishedNotificationJob::dispatch($subscriber, $payload);
                    }
                });
        } catch (\Throwable $e) {
            Log::error('[NewsletterNotificationService] Failed to notify subscribers', [
                'error' => $e->getMessage(),
                'model' => $content::class,
                'id' => $content->getKey(),
            ]);
        }
    }

    protected function isPublished(Model $content): bool
    {
        if (! method_exists($content, 'getStatusClass')) {
            return false;
        }

        $class = $content->getStatusClass();

        if (! method_exists($class, 'publishedStatus')) {
            return false;
        }

        return $content->status === $class::publishedStatus()
            || $content->status?->value === $class::publishedStatus();
    }

    protected function buildPayload(Model $content, array $config): array
    {
        return [
            'type' => $config['type'],
            'title' => (string) $content->{$config['title']},
            'excerpt' => $this->excerpt($content, $config['excerpt']),
            'image' => $this->imageUrl($content, $config['image']),
            'url' => route($config['route'], $content),
        ];
    }

    protected function excerpt(Model $content, string $field): ?string
    {
        $value = $content->{$field} ?? null;

        if (! $value) {
            return null;
        }

        $text = Str::of(strip_tags((string) $value))->replaceMatches('/\s+/', ' ')->trim();

        return $text->length() > 160 ? $text->limit(160)->toString() : $text->toString();
    }

    protected function imageUrl(Model $content, string $field): ?string
    {
        $path = $content->{$field} ?? null;

        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}
