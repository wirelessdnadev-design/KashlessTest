<?php

namespace App\Livewire\TournamentMatches;

use App\Models\TournamentMatch;
use App\Models\Tournament;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

/**
 * Componente para listar y gestionar partidos de un torneo.
 * Permite filtrar por estado, jornada, fase y búsqueda por equipos o campo de juego.
 * Incluye funcionalidad para cancelar partidos con auditoría.
 *
 * @package App\Livewire\TournamentMatches
 * @author Julio Flores
 * @version 1.0.0
 * @date 23/12/2025
 */
class Index extends Component
{
    use WithPagination;

    public Tournament $tournament;

    public $selectedStatus = '';
    public $selectedMatchday = '';
    public $selectedPhase = '';
    public $search = '';

    public $showCancelModal = false;
    public $matchToCancel = null;
    public $cancelReason = '';

    protected $perPage = 10;

    protected $queryString = [
        'selectedStatus'      => ['except' => ''],
        'selectedMatchday'    => ['except' => ''],
        'search'              => ['except' => ''],
    ];

    public function mount(Tournament $tournament)
    {
        $this->authorize('view', TournamentMatch::class);
        $this->tournament = $tournament;
    }

    public function resetFilters()
    {
        $this->reset([
            'selectedStatus',
            'selectedMatchday',
            'selectedPhase',
            'search'
        ]);
        $this->resetPage();
    }

    public function openCancelModal($matchId)
    {
        $match = TournamentMatch::find($matchId);

        if (!$match) {
            session()->flash('error', 'Partido no encontrado.');
            return;
        }

        $this->authorize('delete', $match);

        $this->matchToCancel = $match;
        $this->cancelReason = '';
        $this->showCancelModal = true;
    }

    public function cancelMatch()
    {
        if (!$this->matchToCancel) {
            $this->showCancelModal = false;
            return;
        }

        try {
            DB::transaction(function () {
                $before = $this->matchToCancel->toArray();

                $this->matchToCancel->update([
                    'status'     => 'CANCELADO',
                    'updated_by' => auth()->id(),
                ]);

                $after = $this->matchToCancel->fresh()->toArray();

                $this->matchToCancel->audit(
                    'tournament_matches.cancelled',
                    $before,
                    $after,
                    true,
                    ['reason' => $this->cancelReason]
                );

                session()->flash('success', 'Partido cancelado exitosamente.');
            });

        } catch (\Throwable $e) {
            session()->flash('error', 'Error al cancelar el partido: ' . $e->getMessage());
        }

        $this->showCancelModal = false;
        $this->matchToCancel   = null;
        $this->cancelReason    = '';
    }

    public function getMatchesProperty()
    {
        $query = TournamentMatch::with([
            'tournament',
            'homeTeam',
            'awayTeam',
            'homeGroup',
            'awayGroup',
            'playingField'
        ])
            ->orderBy('status', 'asc')
            ->where('tournament_id', $this->tournament->id);

        if ($this->selectedStatus) {
            $query->where('status', $this->selectedStatus);
        }

        if ($this->selectedMatchday) {
            $query->where('matchday', $this->selectedMatchday);
        }

        if ($this->selectedPhase) {
            $query->where('phase', $this->selectedPhase);
        }

        if ($this->search) {
            $query->where(function($q) {
                $q->whereHas('homeTeam', function($sq) {
                    $sq->where('name', 'like', "%{$this->search}%");
                })
                    ->orWhereHas('awayTeam', function($sq) {
                        $sq->where('name', 'like', "%{$this->search}%");
                    })
                    ->orWhereHas('homeGroup', function($sq) {
                        $sq->where('name', 'like', "%{$this->search}%");
                    })
                    ->orWhereHas('awayGroup', function($sq) {
                        $sq->where('name', 'like', "%{$this->search}%");
                    })
                    ->orWhereHas('playingField', function($sq) {
                        $sq->where('name', 'like', "%{$this->search}%");
                    });
            });
        }

        return $query->orderBy('match_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->paginate($this->perPage);
    }

    public function getMatchdaysProperty()
    {
        return TournamentMatch::where('tournament_id', $this->tournament->id)
            ->select('matchday')
            ->distinct()
            ->orderBy('matchday')
            ->pluck('matchday');
    }

    public function getPhasesProperty()
    {
        return TournamentMatch::where('tournament_id', $this->tournament->id)
            ->select('phase')
            ->whereNotNull('phase')
            ->distinct()
            ->orderBy('phase')
            ->pluck('phase');
    }

    public function render()
    {
        return view('livewire.tournament-matches.index', [
            'matches' => $this->matches,
            'matchdays' => $this->matchdays,
            'phases' => $this->phases,
        ])->layout('layouts.app');
    }
}
