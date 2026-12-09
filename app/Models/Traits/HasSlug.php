<?php

declare(strict_types=1);

namespace App\Models\Traits;

use Illuminate\Support\Str;

trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::creating(function (self $model): void {
            if (empty($model->{$model->getSlugColumn()})) {
                $slug = $model->generateSlug();
                $model->{$model->getSlugColumn()} = $model->ensureUniqueSlug($slug);
            }
        });

        static::updating(function (self $model): void {
            if ($model->shouldRegenerateSlug() && empty($model->{$model->getSlugColumn()})) {
                $slug = $model->generateSlug();
                $model->{$model->getSlugColumn()} = $model->ensureUniqueSlug($slug);
            }
        });
    }

    public function getSlugColumn(): string
    {
        return $this->slugColumn ?? 'slug';
    }

    public function getSlugSource(): string
    {
        return $this->slugSource ?? 'name';
    }

    public function generateSlug(): string
    {
        $source = $this->getSlugSource();

        return Str::slug($this->{$source} ?? '');
    }

    public function ensureUniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $column = $this->getSlugColumn();
        $original = $slug;
        $counter = 1;

        do {
            $query = static::withTrashed()->where($column, $slug);
            if ($ignoreId !== null) {
                $query->where('id', '!=', $ignoreId);
            }
            if (! $query->exists()) {
                break;
            }
            $slug = $original.'-'.$counter++;
        } while (true);

        return $slug;
    }

    protected function shouldRegenerateSlug(): bool
    {
        return $this->slugShouldUpdate ?? false;
    }
}
