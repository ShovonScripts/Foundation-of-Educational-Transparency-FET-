<?php

declare(strict_types=1);

namespace App\Policies;

class FetNewsPolicy extends BasePolicy
{
    protected string $permissionPrefix = 'news';
}
