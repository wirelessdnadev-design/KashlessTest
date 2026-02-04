<?php

namespace App\Policies;

use App\Models\User;

class ReportPolicy
{
    public function view(User $user): bool
    {
        return $user->hasPermissionForModule('reports');
    }

    public function exportServiceSales(User $user): bool
    {
        return $user->hasPermission('reports_exports.service_sales');
    }

    public function exportStudentsPayments(User $user): bool
    {
        return $user->hasPermission('reports_exports.students_payments');
    }

    public function exportOrganizerTournamentPayments(User $user): bool
    {
        return $user->hasPermission('reports_exports.organizer_tournament_payments');
    }
}
