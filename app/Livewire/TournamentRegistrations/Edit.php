<?php

namespace App\Livewire\TournamentRegistrations;

use Livewire\Component;
use App\Models\TournamentRegistration;
use App\Models\Tournament;
use App\Models\Teams;
use App\Models\Group;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\UpdateTournamentRegistrationRequest;

/**
 * Componente Livewire para editar inscripciones de torneos.
 * @package App\Livewire\TournamentRegistrations
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-18
 */

/**
 * Se agrego limitTeams para limitar la cantidad de equipos que se muestran en el dropdown de busqueda de equipos
 * @date 2026-01-28
 * @author Ian Labrada
 * @version 1.0.1
 */
class Edit extends Component
{
    protected $limitTeams = 10;
    public $registrationId;
    public $tournament_id;
    public $team_id;
    public $group_id;
    public $registration_date;
    public $fixed_weekday;
    public $fixed_time;
    public $had_rest;
    public $tournaments = [];
    public $teams = [];
    public $groups = [];
    public $showGroups = false;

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
    public $registration_type;

    public function mount($registration)
    {
        $registrationModel = TournamentRegistration::findOrFail($registration);
        $this->authorize('update', $registrationModel);

        $this->registrationId    = $registrationModel->id;
        $this->tournament_id     = $registrationModel->tournament_id;
        $this->team_id           = $registrationModel->team_id;
        $this->group_id          = $registrationModel->group_id;
        $this->registration_date = $registrationModel->registration_date->format('Y-m-d');
        $this->fixed_weekday     = $registrationModel->fixed_weekday;
        $this->fixed_time        = $registrationModel->fixed_time ? \Carbon\Carbon::parse($registrationModel->fixed_time)->format('H:i') : null;
        $this->had_rest          = $registrationModel->had_rest;

        $this->registration_type = $registrationModel->group_id ? 'group' : 'team';

        if ($this->team_id) {
            $team = Teams::find($this->team_id);
            if ($team)
                $this->teamSearch = $team->name;
        }

        $this->tournaments = Tournament::forUserComplexRelated()
            ->where(function($q) {
                $q->whereIn('status', ['ACTIVO'])
                    ->orWhere('id', $this->tournament_id);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $this->teams = Teams::forUserComplexRelated()
            ->where(function($q) {
                $q->where('is_active', true)
                    ->orWhere('id', $this->team_id);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        if ($this->tournament_id) {
            $tournament = Tournament::find($this->tournament_id);
            if ($tournament && $tournament->type === 'INTERNO') {
                $this->showGroups = true;
                $this->groups = Group::whereHas('category.businessUnit', function($q) use ($tournament) {
                    $q->where('id', $tournament->business_unit_id);
                })
                    ->where(function($q) {
                        $q->where('is_active', true)
                            ->orWhere('id', $this->group_id);
                    })
                    ->orderBy('created_at', 'desc')
                    ->get();
            }
        }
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
                ->limit($this->limitTeams)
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
        $request = new UpdateTournamentRegistrationRequest();
        $request->merge([
            'tournament_id'     => $this->tournament_id,
            'team_id'           => $this->team_id,
            'group_id'          => $this->group_id,
            'registration_type' => $this->registration_type,
            'registration_id'   => $this->registrationId,
        ]);

        return $request->rules();
    }

    public function messages()
    {
        return (new UpdateTournamentRegistrationRequest())->messages();
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $registration = TournamentRegistration::findOrFail($this->registrationId);
                $before = $registration->toArray();

                $registration->update([
                    ...$this->only([
                        'tournament_id',
                        'team_id',
                        'group_id',
                        'registration_date',
                        'fixed_weekday',
                        'fixed_time',
                        'had_rest'
                    ]),
                    'updated_by' => auth()->id(),
                ]);

                $after = $registration->fresh()->toArray();
                $registration->audit('tournament_registrations.update', $before, $after, true);
                session()->flash('success', 'Inscripción actualizada correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($registration))
                $registration->audit('tournament_registrations.update', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al actualizar la inscripción.');
        }

        return redirect()->route('tournament-registrations.index');
    }

    public function render()
    {
        return view('livewire.tournament-registrations.edit')->layout('layouts.app');
    }
}
