<?php

namespace App\Policies;

use App\Models\User;

class TournamentPolicy
{
    public function view(User $user): bool
    {
        return $user->hasPermissionForModule('tournaments');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('tournaments.create');
    }

    public function update(User $user): bool
    {
        return $user->hasPermission('tournaments.update');
    }
}
