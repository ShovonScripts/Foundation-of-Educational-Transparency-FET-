<?php

declare(strict_types=1);

namespace App\Policies;

class BlogLikePolicy extends BasePolicy
{
    protected string $permissionPrefix = 'blog-likes';
}
