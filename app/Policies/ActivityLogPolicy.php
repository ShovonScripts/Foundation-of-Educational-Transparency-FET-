<?php

declare(strict_types=1);

namespace App\Policies;

class ActivityLogPolicy extends BasePolicy
{
    protected string $permissionPrefix = 'activity';
}
