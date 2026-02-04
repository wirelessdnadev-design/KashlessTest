<?php

namespace App\Policies;

use App\Models\User;

class KidPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user): bool
    {
        return $user->hasPermissionForModule('kids');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('kids.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('kids.update');
    }

    /**
     * Determine whether the user can deactivate the model.
     */
    public function deactivate(User $user): bool
    {
        return $user->hasPermission('kids.deactivate');
    }
}
