<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Services\ActivityLogService;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\DB;

class LoginListener
{
    protected const MAX_DEVICES = 5;

    public function __construct(
        protected ActivityLogService $service
    ) {}

    public function handle(Login $event): void
    {
        $user = $event->user;

        $this->service->logLogin(
            (int) $user->getKey(),
            (string) $user->email,
        );

        $sessions = DB::table('sessions')
            ->where('user_id', $user->getKey())
            ->orderBy('last_activity', 'desc')
            ->get();

        if ($sessions->count() > self::MAX_DEVICES) {
            $excess = $sessions->slice(self::MAX_DEVICES);

            DB::table('sessions')
                ->whereIn('id', $excess->pluck('id'))
                ->delete();
        }
    }
}
