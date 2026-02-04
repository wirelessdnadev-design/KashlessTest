<?php

namespace App\Policies;

use App\Models\User;

class NotificationCampaignPolicy
{
    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user): bool
    {
        return $user->hasPermissionForModule('notification_campaigns');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('notification_campaigns.create');
    }

    public function update(User $user): bool
    {
        return $user->hasPermission('notification_campaigns.update');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermission('notification_campaigns.delete');
    }

    public function send(User $user): bool
    {
        return $user->hasPermission('notification_campaigns.send');
    }
}
