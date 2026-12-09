<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;

abstract class BasePolicy
{
    protected string $permissionPrefix;

    public function viewAny(User $user): bool
    {
        return $user->can("{$this->permissionPrefix}.view");
    }

    public function view(User $user, ?object $model = null): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->can("{$this->permissionPrefix}.create");
    }

    public function update(User $user, object $model): bool
    {
        return $user->can("{$this->permissionPrefix}.edit");
    }

    public function delete(User $user, object $model): bool
    {
        return $user->can("{$this->permissionPrefix}.delete");
    }

    public function restore(User $user, object $model): bool
    {
        return $this->delete($user, $model);
    }

    public function forceDelete(User $user, object $model): bool
    {
        return $this->delete($user, $model);
    }

    /** Bulk actions */
    public function bulkDelete(User $user): bool
    {
        return $user->can("{$this->permissionPrefix}.delete");
    }

    public function bulkRestore(User $user): bool
    {
        return $user->can("{$this->permissionPrefix}.delete");
    }

    public function bulkPublish(User $user): bool
    {
        return $user->can("{$this->permissionPrefix}.edit");
    }

    public function bulkArchive(User $user): bool
    {
        return $user->can("{$this->permissionPrefix}.edit");
    }

    public function bulkFeature(User $user): bool
    {
        return $user->can("{$this->permissionPrefix}.edit");
    }

    public function bulkUnfeature(User $user): bool
    {
        return $user->can("{$this->permissionPrefix}.edit");
    }

    public function bulkForceDelete(User $user): bool
    {
        return $user->can("{$this->permissionPrefix}.delete");
    }

    public function bulkActivate(User $user): bool
    {
        return $user->can("{$this->permissionPrefix}.edit");
    }

    public function bulkDeactivate(User $user): bool
    {
        return $user->can("{$this->permissionPrefix}.edit");
    }

    public function bulkMarkRead(User $user): bool
    {
        return $user->can("{$this->permissionPrefix}.edit");
    }

    public function bulkMarkUnread(User $user): bool
    {
        return $user->can("{$this->permissionPrefix}.edit");
    }

    public function bulkMarkReplied(User $user): bool
    {
        return $user->can("{$this->permissionPrefix}.edit");
    }

    public function bulkSubscribe(User $user): bool
    {
        return $user->can("{$this->permissionPrefix}.edit");
    }

    public function bulkUnsubscribe(User $user): bool
    {
        return $user->can("{$this->permissionPrefix}.edit");
    }
}
