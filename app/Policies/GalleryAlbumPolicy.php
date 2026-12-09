<?php

declare(strict_types=1);

namespace App\Policies;

class GalleryAlbumPolicy extends BasePolicy
{
    protected string $permissionPrefix = 'gallery';
}
