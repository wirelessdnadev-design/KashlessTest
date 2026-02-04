<?php

namespace App\Policies;

use App\Models\TicketQr;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TicketQrPolicy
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
        return $user->hasPermissionForModule('ticket_qrs');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermission('ticket_qrs.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user): bool
    {
        return $user->hasPermission('ticket_qrs.update');
    }

    public function deactivate(User $user): bool
    {
        return $user->hasPermission('ticket_qrs.deactivate');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TicketQr $ticketQr): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, TicketQr $ticketQr): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, TicketQr $ticketQr): bool
    {
        return false;
    }
}
