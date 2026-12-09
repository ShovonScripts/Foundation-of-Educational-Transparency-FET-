<?php

declare(strict_types=1);

namespace App\Policies;

class BookCategoryPolicy extends BasePolicy
{
    protected string $permissionPrefix = 'book-categories';
}
