<?php

declare(strict_types=1);

namespace App\Policies;

class BookPolicy extends BasePolicy
{
    protected string $permissionPrefix = 'books';
}
