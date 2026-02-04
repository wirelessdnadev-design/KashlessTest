<?php

namespace App\Livewire\TeamMatchRefereeFees;

use App\Models\TeamMatchRefereeFee;
use App\Models\Teams;
use App\Models\Tournament;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Componente para listar los arbitrajes, basados en el nivel de acceso del
 * usuario logueado(complex,business_unit).
 * Listado con filtros: por torneo, equipo, estado de pago e intervalos de fecha de pago.
 */
class Index extends Component
{
    use WithPagination;
    protected $limit = 10;

    public $filter_tournament = '';
    public $filter_team = '';
    public $filter_payment_status = '';
    public $filter_date_from = '';
    public $filter_date_to = '';

    public $teams = [];
    public $tournaments = [];
    public $search;

    public function mount()
    {
        $this->authorize('view', TeamMatchRefereeFee::class);

        $this->tournaments = Tournament::forUserComplexRelated()
            ->orderBy('name','asc')
            ->get();

        $this->teams = Teams::with('businessUnit')
            ->forUserComplexRelated()
            ->orderBy('is_active','desc')
            ->orderBy('created_at','desc')
            ->get();

    }
    public function updatingFilterTournament()
    {
        $this->resetPage();
    }
    public function updatingFilterTeam()
    {
        $this->resetPage();
    }
    public function clearFilters()
    {
        $this->reset([
            'filter_tournament',
            'filter_team',
            'filter_payment_status',
            'filter_date_from',
            'filter_date_to',
        ]);
        $this->resetPage();
    }

    public function render()
    {
        $refereeFees = TeamMatchRefereeFee::with(['team', 'tournamentMatch', 'serviceSale'])
            ->applyMatchRefereeFeeScope()

            ->when($this->filter_tournament, fn($q) =>
                $q->whereHas('tournamentMatch', fn($q2) =>
                    $q2->where('tournament_id', $this->filter_tournament)
                )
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
            ->when($this->filter_date_from, fn($q) =>
            $q->whereDate('paid_at', '>=', $this->filter_date_from)
            )
            ->when($this->filter_date_to, fn($q) =>
            $q->whereDate('paid_at', '<=', $this->filter_date_to)
            )
            ->orderByDesc('created_at')
            ->paginate($this->limit);

        return view('livewire.team-match-referee-fees.index',
            [
                'refereeFees' => $refereeFees,
                'teams' => $this->teams,
                'tournaments' => $this->tournaments,
            ])->layout('layouts.app');
    }
}
