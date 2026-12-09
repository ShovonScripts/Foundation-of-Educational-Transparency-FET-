<?php

declare(strict_types=1);

namespace App\Policies;

class PartnerPolicy extends BasePolicy
{
    protected string $permissionPrefix = 'partners';
}
