<?php

declare(strict_types=1);

namespace App\Policies;

class PenCategoryPolicy extends BasePolicy
{
    protected string $permissionPrefix = 'pen-categories';
}
