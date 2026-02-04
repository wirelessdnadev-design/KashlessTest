<?php

namespace App\Livewire\TeamFines;

use App\Models\TeamFine;
use App\Models\Teams;
use App\Models\Tournament;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    protected $limit = 10;

    public $tournaments = [];
    public $teams = [];

    public $search;
    public $tournament_id;
    public $team_id;
    public $status;

    public function mount()
    {
        //$this->authorize('view', TeamFine::class);
        $this->tournaments = Tournament::forUserComplexRelated()
            ->orderBy('name','asc')
            ->get();

        $this->teams = Teams::with('businessUnit')
            ->forUserComplexRelated()
            ->orderBy('is_active','desc')
            ->orderBy('created_at','desc')
            ->get();
    }

    public function resetFilters()
    {
        $this->reset([
            'tournament_id',
            'team_id',
            'status',
        ]);
        $this->resetPage();
    }

    public function render()
    {
        $fines = TeamFine::with(['tournamentMatch', 'team', 'serviceSale'])
            ->applyMatchRefereeFeeScope()
            ->when($this->tournament_id, function ($q) {
                $q->whereHas('tournamentMatch', fn ($m) =>
                $m->where('tournament_id', $this->tournament_id)
                );
            })
            ->when($this->team_id, fn ($q) =>
            $q->where('team_id', $this->team_id)
            )
            ->when($this->status, fn ($q) =>
            $q->where('status', $this->status)
            )
            ->latest()
            ->paginate(10);

        return view('livewire.team-fines.index',[
            'fines' => $fines,
        ])->layout('layouts.app');
    }
}
