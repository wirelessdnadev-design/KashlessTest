<?php

namespace App\Policies;

use App\Models\User;

class SystemConfigurationPolicy
{

    /**
     * Determine whether the user can update the model.
     */

    public function update(User $user): bool
    {
        return $user->hasPermission('system_configurations.update');
    }
}
