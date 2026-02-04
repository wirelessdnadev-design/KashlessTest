<?php

namespace App\Livewire\TournamentRegistrations;

use Livewire\Component;
use App\Models\TournamentRegistration;
use App\Models\Tournament;
use App\Models\Teams;
use App\Models\Group;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreTournamentRegistrationRequest;

/**
 * Componente Livewire para crear inscripciones de torneos.
 * @package App\Livewire\TournamentRegistrations
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-18
 */
class Create extends Component
{
    protected $limitTeams = 10;

    public $tournament_id;
    public $team_id;
    public $group_id;
    public $registration_date;
    public $fixed_weekday;
    public $fixed_time;
    public $had_rest = false;

    public $tournaments = [];
    public $teams = [];
    public $groups = [];
    public $showGroups = false;
    public $registration_type = 'team';

    public $availableWeekdays = [
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
        7 => 'Domingo'
    ];

    public string $teamSearch = '';
    public bool $showTeamDropdown = false;
    public $filteredTeams = [];

    public function mount()
    {
        $this->authorize('create', TournamentRegistration::class);

        $this->registration_date = date('Y-m-d');

        $this->tournaments = Tournament::forUserComplexRelated()
            ->whereIn('status', ['ACTIVO'])
            ->orderBy('created_at', 'desc')
            ->get();

        $this->teams = Teams::forUserComplexRelated()
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->limit($this->limitTeams)
            ->get();
    }

    public function updatedTournamentId()
    {
        if ($this->tournament_id) {
            $tournament = Tournament::find($this->tournament_id);

            if ($tournament && $tournament->type === 'INTERNO') {
                $this->showGroups = true;
                $this->groups = Group::whereHas('category.businessUnit', function($q) use ($tournament) {
                    $q->where('id', $tournament->business_unit_id);
                })
                    ->where('is_active', true)
                    ->orderBy('created_at', 'desc')
                    ->get();
            } else {
                $this->showGroups = false;
                $this->group_id = null;
                $this->groups = [];
            }
        } else {
            $this->showGroups = false;
            $this->group_id = null;
            $this->groups = [];
        }
    }

    public function updatedRegistrationType()
    {
        if ($this->registration_type === 'team') {
            $this->group_id = null;
        } else {
            $this->team_id = null;
            $this->teamSearch = '';
        }
    }

    public function updatedTeamSearch()
    {
        if (strlen($this->teamSearch) >= 2) {
            $this->filteredTeams = Teams::forUserComplexRelated()
                ->where('is_active', true)
                ->where(function($q) {
                    $q->where('name', 'like', "%{$this->teamSearch}%")
                        ->orWhereHas('representative', function($query) {
                            $query->where('full_name', 'like', "%{$this->teamSearch}%");
                        })
                        ->orWhereHas('subRepresentative', function($query) {
                            $query->where('full_name', 'like', "%{$this->teamSearch}%");
                        });
                })
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get();
            $this->showTeamDropdown = true;
        } else {
            $this->filteredTeams = Teams::forUserComplexRelated()
                ->where('is_active', true)
                ->orderBy('created_at', 'desc')
                ->limit($this->limitTeams)
                ->get();
            $this->showTeamDropdown = false;
        }
    }

    public function selectTeam($teamId)
    {
        $team = Teams::find($teamId);
        if ($team) {
            $this->team_id = $teamId;
            $this->teamSearch = $team->name;
            $this->showTeamDropdown = false;
        }
    }

    public function clearTeam()
    {
        $this->team_id = null;
        $this->teamSearch = '';
        $this->showTeamDropdown = false;
    }

    public function rules()
    {
        $request = new StoreTournamentRegistrationRequest();
        $request->merge([
            'tournament_id' => $this->tournament_id,
            'team_id' => $this->team_id,
            'group_id' => $this->group_id,
            'registration_type' => $this->registration_type,
        ]);

        return $request->rules();
    }

    public function messages()
    {
        return (new StoreTournamentRegistrationRequest())->messages();
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $registration = TournamentRegistration::create([
                    ...$this->only([
                        'tournament_id',
                        'team_id',
                        'group_id',
                        'registration_date',
                        'fixed_weekday',
                        'fixed_time',
                        'had_rest'
                    ]),
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                $registration->audit('tournament_registrations.create', null, $registration->toArray(), true);
                session()->flash('success', 'Inscripción creada correctamente!');
            });
        } catch (\Throwable $e) {
            if(isset($registration))
                $registration->audit('tournament_registrations.create', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al crear la inscripción.');
        }

        return redirect()->route('tournament-registrations.index');
    }

    public function render()
    {
        return view('livewire.tournament-registrations.create')->layout('layouts.app');
    }
}
