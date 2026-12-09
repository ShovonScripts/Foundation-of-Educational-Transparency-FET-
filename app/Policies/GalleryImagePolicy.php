<?php

declare(strict_types=1);

namespace App\Policies;

class GalleryImagePolicy extends BasePolicy
{
    protected string $permissionPrefix = 'gallery';
}
