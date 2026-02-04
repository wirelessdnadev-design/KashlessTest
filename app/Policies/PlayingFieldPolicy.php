<?php

namespace App\Policies;

use App\Models\PlayingField;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PlayingFieldPolicy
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
        return $user->hasPermissionForModule('playing_fields');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('playing_fields.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('playing_fields.update');
    }

    public function deactivate(User $user): bool
    {
        return $user->hasPermission('playing_fields.deactivate');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, PlayingField $field): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, PlayingField $field): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, PlayingField $field): bool
    {
        return false;
    }
}
