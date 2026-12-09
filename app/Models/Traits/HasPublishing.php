<?php

declare(strict_types=1);

namespace App\Models\Traits;

use App\Models\User;
use App\Services\NewsletterNotificationService;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait HasPublishing
{
    protected static function bootHasPublishing(): void
    {
        static::saving(function ($model) {
            $status = $model->status instanceof \BackedEnum ? $model->status->value : $model->status;
            $published = $model->getStatusClass()::publishedStatus();

            if ($status === $published && empty($model->published_at)) {
                $model->published_at = now();
            }
        });

        static::saved(function ($model) {
            if (! $model->wasChanged('status')) {
                return;
            }

            $published = $model->getStatusClass()::publishedStatus();
            $status = $model->status instanceof \BackedEnum ? $model->status->value : $model->status;

            if ($status === $published) {
                app(NewsletterNotificationService::class)->notifyNewContent($model);
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function publish(): void
    {
        $this->status = $this->getStatusClass()::publishedStatus();
        $this->published_at = $this->published_at ?? now();
        $this->save();
    }

    public function unpublish(): void
    {
        $this->status = $this->getStatusClass()::tryFrom('draft')?->value ?? 'draft';
        $this->save();
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function scopeNotFeatured($query)
    {
        return $query->where('featured', false);
    }

    public function scopeLatestPublished($query)
    {
        return $query->latest('published_at');
    }

    public function scopeByAuthor($query, User|int $author)
    {
        $id = $author instanceof User ? $author->id : $author;

        return $query->where('author_id', $id);
    }
}
