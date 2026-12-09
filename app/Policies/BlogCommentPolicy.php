<?php

declare(strict_types=1);

namespace App\Policies;

class BlogCommentPolicy extends BasePolicy
{
    protected string $permissionPrefix = 'blog-comments';
}
