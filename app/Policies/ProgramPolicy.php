<?php

declare(strict_types=1);

namespace App\Policies;

class ProgramPolicy extends BasePolicy
{
    protected string $permissionPrefix = 'programs';
}
