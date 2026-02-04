<?php

namespace App\Policies;

use App\Models\SportsCategory;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SportsCategoryPolicy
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
        return $user->hasPermissionForModule('sports_categories');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('sports_categories.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('sports_categories.update');
    }

    public function deactivate(User $user): bool
    {
        return $user->hasPermission('sports_categories.deactivate');
    }
}
