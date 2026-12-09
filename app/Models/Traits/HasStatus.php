<?php

declare(strict_types=1);

namespace App\Models\Traits;

use App\Enums\Status;

trait HasStatus
{
    public function getStatusClass(): string
    {
        return $this->statusClass ?? Status::class;
    }

    public function initializeHasStatus(): void
    {
        $this->casts['status'] = $this->getStatusClass();
    }

    public function isStatus(mixed $status): bool
    {
        if ($status instanceof \BackedEnum) {
            return $this->status === $status;
        }

        return $this->status === $status;
    }

    public function scopePublished($query)
    {
        $class = $this->getStatusClass();

        if (method_exists($class, 'publishedStatus')) {
            return $query->where('status', $class::publishedStatus());
        }

        return $query;
    }

    public function scopeActive($query)
    {
        $class = $this->getStatusClass();

        if (method_exists($class, 'activeStatus')) {
            return $query->where('status', $class::activeStatus());
        }

        return $query;
    }

    public function scopeVisible($query)
    {
        $class = $this->getStatusClass();

        if (method_exists($class, 'publishedStatus')) {
            return $query->where('status', $class::publishedStatus());
        }

        if (method_exists($class, 'activeStatus')) {
            return $query->where('status', $class::activeStatus());
        }

        return $query;
    }

    public function scopeWhereStatus($query, mixed $status)
    {
        $value = $status instanceof \BackedEnum ? $status->value : $status;

        return $query->where('status', $value);
    }
}
