<?php

declare(strict_types=1);

namespace App\Policies;

class ContactMessagePolicy extends BasePolicy
{
    protected string $permissionPrefix = 'contacts';
}
