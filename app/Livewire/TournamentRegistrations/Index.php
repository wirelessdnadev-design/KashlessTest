<?php

namespace App\Livewire\TournamentRegistrations;

use App\Models\Teams;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\TournamentRegistration;
use App\Models\Tournament;
use App\Models\TournamentMatch;

/**
 * Componente Livewire para listar inscripciones de torneos.
 * @package App\Livewire\TournamentRegistrations
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-18
 */
class Index extends Component
{
    use WithPagination;

    protected $perPage = 10;

    public $filter_tournament = '';
    public $filter_team = '';
    public $filter_payment_status = '';
    public $filter_has_rest = '';
    public $filter_date_from = '';
    public $filter_date_to = '';
    public $confirmingDeactivate = false;
    public $registrationToDeactivate = null;
    public $hasPendingMatches = false;
    public $pendingMatchesCount = 0;

    protected $queryString = [
        'filter_tournament',
        'filter_team',
        'filter_payment_status',
        'filter_has_rest',
        'filter_date_from',
        'filter_date_to',
    ];

    public function mount()
    {
        $this->authorize('view', TournamentRegistration::class);
    }

    public function updatingFilterTournament()
    {
        $this->resetPage();
    }

    public function updatingFilterTeam()
    {
        $this->resetPage();
    }

    public function updatingFilterPaymentStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterHasRest()
    {
        $this->resetPage();
    }

    public function updatingFilterDateFrom()
    {
        $this->resetPage();
    }

    public function updatingFilterDateTo()
    {
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->reset([
            'filter_tournament',
            'filter_team',
            'filter_payment_status',
            'filter_has_rest',
            'filter_date_from',
            'filter_date_to',
        ]);
        $this->resetPage();
    }

    public function confirmDeactivate($registrationId)
    {
        $this->registrationToDeactivate = TournamentRegistration::with(['tournament', 'team', 'group'])
            ->findOrFail($registrationId);

        $this->checkPendingMatches();

        if (!$this->hasPendingMatches) {
            $this->confirmingDeactivate = true;
        } else {
            session()->flash('error', 'No se puede desactivar. Hay ' . $this->pendingMatchesCount . ' partido(s) pendiente(s).');
        }
    }

    private function checkPendingMatches()
    {
        $query = TournamentMatch::where('tournament_id', $this->registrationToDeactivate->tournament_id)
            ->whereIn('status', ['PROGRAMADO', 'PENDIENTE']);

        if ($this->registrationToDeactivate->team_id) {
            $query->where(function($q) {
                $q->where('home_team_id', $this->registrationToDeactivate->team_id)
                    ->orWhere('away_team_id', $this->registrationToDeactivate->team_id);
            });
        } else {
            $query->where(function($q) {
                $q->where('home_group_id', $this->registrationToDeactivate->group_id)
                    ->orWhere('away_group_id', $this->registrationToDeactivate->group_id);
            });
        }

        $this->pendingMatchesCount = $query->count();
        $this->hasPendingMatches = $this->pendingMatchesCount > 0;
    }

    public function deactivate()
    {
        if (!$this->registrationToDeactivate)
            return;

        try {
            DB::transaction(function () {
                $before = $this->registrationToDeactivate->toArray();

                $this->registrationToDeactivate->update([
                    'is_active' => false,
                    'updated_by' => auth()->id(),
                ]);

                $after = $this->registrationToDeactivate->fresh()->toArray();
                $this->registrationToDeactivate->audit('tournament_registrations.deactivate', $before, $after, true);

                session()->flash('success', 'Inscripción desactivada correctamente!');
            });
        } catch (\Throwable $e) {
            $this->registrationToDeactivate->audit('tournament_registrations.deactivate', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al desactivar la inscripción.');
        }

        $this->confirmingDeactivate = false;
        $this->registrationToDeactivate = null;
    }

    public function render()
    {
        $tournaments = Tournament::forUserComplexRelated()
            ->orderBy('created_at','desc')
            ->get();

        $teams = Teams::with('businessUnit')
            ->forUserComplexRelated()
            ->orderBy('is_active','desc')
            ->orderBy('created_at','desc')
            ->get();

        $registrations = TournamentRegistration::with([
            'tournament',
            'team',
            'group',
            'serviceSale',
            'creator',
            'updater'
        ])
            ->whereHas('tournament', function ($q) {
                $q->forUserComplexRelated();
            })
            ->when($this->filter_tournament, fn($q) =>
            $q->where('tournament_id', $this->filter_tournament)
            )
            ->when($this->filter_team, fn($q) =>
            $q->where('team_id', $this->filter_team)
            )
            ->when($this->filter_payment_status === 'paid', fn($q) =>
            $q->whereNotNull('service_sale_id')
            )
            ->when($this->filter_payment_status === 'unpaid', fn($q) =>
            $q->whereNull('service_sale_id')
            )
            ->when($this->filter_has_rest === '1', fn($q) =>
            $q->where('had_rest', true)
            )
            ->when($this->filter_has_rest === '0', fn($q) =>
            $q->where('had_rest', false)
            )
            ->when($this->filter_date_from, fn($q) =>
            $q->where('registration_date', '>=', $this->filter_date_from)
            )
            ->when($this->filter_date_to, fn($q) =>
            $q->where('registration_date', '<=', $this->filter_date_to)
            )
            ->orderBy('registration_date', 'desc')
            ->paginate($this->perPage);

        return view('livewire.tournament-registrations.index', [
            'registrations' => $registrations,
            'tournaments' => $tournaments,
            'teams' => $teams,
        ])->layout('layouts.app');
    }
}
