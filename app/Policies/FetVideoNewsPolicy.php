<?php

declare(strict_types=1);

namespace App\Policies;

class FetVideoNewsPolicy extends BasePolicy
{
    protected string $permissionPrefix = 'video-news';
}
