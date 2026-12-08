<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

abstract class AdminPanelPolicy
{
    protected bool $superadminOnly = false;

    public function before(User $user, string $ability): ?bool
    {
        if (! $user->is_active) {
            return false;
        }

        return $user->isSuperadmin() ? true : null;
    }

    protected function allows(User $user): bool
    {
        if (! $user->isAdmin()) {
            return false;
        }

        return ! $this->superadminOnly || $user->isSuperadmin();
    }

    public function viewAny(User $user): bool
    {
        return $this->allows($user);
    }

    public function view(User $user, Model $model): bool
    {
        return $this->allows($user);
    }

    public function create(User $user): bool
    {
        return $this->allows($user);
    }

    public function update(User $user, Model $model): bool
    {
        return $this->allows($user);
    }

    public function delete(User $user, Model $model): bool
    {
        return $this->allows($user);
    }

    public function deleteAny(User $user): bool
    {
        return $this->allows($user);
    }

    public function restore(User $user, Model $model): bool
    {
        return $this->allows($user);
    }

    public function restoreAny(User $user): bool
    {
        return $this->allows($user);
    }

    public function forceDelete(User $user, Model $model): bool
    {
        return $this->allows($user);
    }

    public function forceDeleteAny(User $user): bool
    {
        return $this->allows($user);
    }

    public function reorder(User $user): bool
    {
        return $this->allows($user);
    }
}
