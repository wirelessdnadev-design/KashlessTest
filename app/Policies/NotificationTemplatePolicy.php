<?php

namespace App\Policies;

use App\Models\User;

class NotificationTemplatePolicy
{
    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user): bool
    {
        return $user->hasPermissionForModule('notification_templates');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('notification_templates.create');
    }

    public function update(User $user): bool
    {
        return $user->hasPermission('notification_templates.update');
    }

    public function deactivate(User $user): bool
    {
        return $user->hasPermission('notification_templates.deactivate');
    }
}
