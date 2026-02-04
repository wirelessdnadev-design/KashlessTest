<?php

namespace App\Policies;

use App\Models\User;

class TournamentRegistrationPolicy
{
    public function view(User $user): bool
    {
        return $user->hasPermissionForModule('tournament_registrations');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('tournament_registrations.create');
    }

    public function update(User $user): bool
    {
        return $user->hasPermission('tournament_registrations.update');
    }

    public function deactivate(User $user): bool
    {
        return $user->hasPermission('tournament_registrations.deactivate');
    }
}
