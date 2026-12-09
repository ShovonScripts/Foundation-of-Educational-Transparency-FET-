<?php

declare(strict_types=1);

namespace App\Policies;

class PenFeedPostPolicy extends BasePolicy
{
    protected string $permissionPrefix = 'pen-feed';
}
