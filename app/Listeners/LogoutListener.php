<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Services\ActivityLogService;
use Illuminate\Auth\Events\Logout;

class LogoutListener
{
    public function __construct(
        protected ActivityLogService $service
    ) {}

    public function handle(Logout $event): void
    {
        $user = $event->user;

        if (! $user) {
            return;
        }

        $this->service->logLogout(
            (int) $user->getKey(),
            (string) $user->email,
        );
    }
}
