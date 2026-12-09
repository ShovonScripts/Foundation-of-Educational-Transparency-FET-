<?php

declare(strict_types=1);

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Concerns\HasUuids as LaravelHasUuids;

trait HasUuid
{
    use LaravelHasUuids;

    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}
