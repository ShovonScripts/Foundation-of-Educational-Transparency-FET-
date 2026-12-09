<?php

declare(strict_types=1);

namespace App\Observers;

use App\Enums\ContentStatus;
use App\Enums\EventStatus;
use App\Enums\TestimonialStatus;
use Illuminate\Database\Eloquent\Model;

class ContentObserver
{
    public function saving(Model $model): void
    {
        $this->handlePublishing($model);
        $this->cleanSeoFields($model);
    }

    protected function handlePublishing(Model $model): void
    {
        if (! $model->isDirty('status')) {
            return;
        }

        $publishedValues = $this->getPublishedValues();

        if (in_array($model->status, $publishedValues, true)) {
            if (is_null($model->published_at)) {
                $model->published_at = now();
            }
        }
    }

    protected function cleanSeoFields(Model $model): void
    {
        $seoFields = ['meta_title', 'meta_description', 'meta_keywords', 'og_image', 'canonical_url'];

        foreach ($seoFields as $field) {
            if ($model->isDirty($field) && $model->{$field} === '') {
                $model->{$field} = null;
            }
        }
    }

    protected function getPublishedValues(): array
    {
        return [
            ContentStatus::Published->value,
            EventStatus::Published->value,
            TestimonialStatus::Published->value,
        ];
    }
}
