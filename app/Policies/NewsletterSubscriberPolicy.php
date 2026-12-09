<?php

declare(strict_types=1);

namespace App\Policies;

class NewsletterSubscriberPolicy extends BasePolicy
{
    protected string $permissionPrefix = 'newsletter';
}
