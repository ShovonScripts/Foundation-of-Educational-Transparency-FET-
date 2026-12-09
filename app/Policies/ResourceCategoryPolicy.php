<?php

declare(strict_types=1);

namespace App\Policies;

class ResourceCategoryPolicy extends BasePolicy
{
    protected string $permissionPrefix = 'resource-categories';
}
