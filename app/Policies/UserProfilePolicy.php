<?php

namespace App\Policies;

use App\Models\Userprofile;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserProfilePolicy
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
        return $user->hasPermissionForModule('users');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('users.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('users.update');
    }

    public function deactivate(User $user): bool
    {
        return $user->hasPermission('users.deactivate');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Userprofile $userprofile): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Userprofile $userprofile): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Userprofile $userprofile): bool
    {
        return false;
    }
}
