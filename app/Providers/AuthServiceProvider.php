<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Policies\ReportPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [];

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::define('reports.view', [ReportPolicy::class, 'view']);
        Gate::define('reports.service-sales', [ReportPolicy::class, 'exportServiceSales']);
        Gate::define('reports.students-payments',[ReportPolicy::class, 'exportStudentsPayments']);
        Gate::define('reports.organizer-tournament-payments', [ReportPolicy::class, 'exportOrganizerTournamentPayments']);
    }
}
