<?php

declare(strict_types=1);

namespace App\Observers;

use App\Services\ActivityLogService;
use Illuminate\Database\Eloquent\Model;

class ActivityLogObserver
{
    public function __construct(
        protected ActivityLogService $service
    ) {}

    public function created(Model $model): void
    {
        $this->service->logCreate($model);
    }

    public function updated(Model $model): void
    {
        $this->service->logUpdate($model);
    }

    public function deleted(Model $model): void
    {
        $this->service->logDelete($model);
    }

    public function restored(Model $model): void
    {
        $this->service->logRestore($model);
    }
}
