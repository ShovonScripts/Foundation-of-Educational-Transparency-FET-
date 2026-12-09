<?php

declare(strict_types=1);

namespace App\Policies;

class ResourcePolicy extends BasePolicy
{
    protected string $permissionPrefix = 'resources';
}
