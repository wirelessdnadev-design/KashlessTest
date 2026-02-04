<?php

namespace App\Policies;

use App\Models\TeamPlayer;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TeamPlayerPolicy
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
    public function view(User $user, TeamPlayer $teamPlayer): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('team_players.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, TeamPlayer $teamPlayer): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TeamPlayer $teamPlayer): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, TeamPlayer $teamPlayer): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, TeamPlayer $teamPlayer): bool
    {
        return false;
    }
}
