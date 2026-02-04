<?php

namespace App\Policies;

use App\Models\BusinessType;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BusinessTypePolicy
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
        return $user->hasPermissionForModule('business_types');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('business_types.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('business_types.update');
    }

    public function deactivate(User $user): bool
    {
        return $user->hasPermission('business_types.deactivate');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, BusinessType $businessType): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, BusinessType $businessType): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, BusinessType $businessType): bool
    {
        return false;
    }
}
