<?php

declare(strict_types=1);

namespace App\Models\Traits;

trait HasSortOrder
{
    public function scopeOrdered($query, string $direction = 'asc')
    {
        return $query->orderBy('sort_order', $direction);
    }

    public function scopeSorted($query, string $column = 'sort_order', string $direction = 'asc')
    {
        return $query->orderBy($column, $direction);
    }
}
