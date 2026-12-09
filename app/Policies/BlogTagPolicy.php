<?php

declare(strict_types=1);

namespace App\Policies;

class BlogTagPolicy extends BasePolicy
{
    protected string $permissionPrefix = 'blog-tags';
}
