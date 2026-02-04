<?php

namespace App\Livewire\TournamentMatches;

use App\Http\Requests\StoreTournamentMatchRequest;
use App\Models\PlayingField;
use App\Models\Service;
use App\Models\SystemConfiguration;
use App\Models\TeamMatchRefereeFee;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Models\TournamentRegistration;
use App\Traits\ValidatesFieldAvailability;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

/**
 * Componente para crear partidos de torneos.
 * Gestiona la selección de participantes (equipos o grupos) del torneo seleccionado y
 * la validación de disponibilidad de canchas.
 * Ademas genera la auditoria de creación de partidos.
 *
 *
 * @package App\Livewire\TournamentMatches
 * @author Julio Flores
 * @version 1.0.0
 * @date 30-12-2025
 */
class Create extends Component
{
    use ValidatesFieldAvailability;

    public Tournament $tournament;

    public $home_participant_id = '';
    public $away_participant_id = '';

    public $home_participant_type = '';
    public $away_participant_type = '';

    public $playing_field_id = '';
    public $matchday         = 1;
    public $group            = '';
    public $phase            = '';
    public $match_date       = '';
    public $start_time       = '';
    public $end_time         = '';
    public $home_score       = null;
    public $away_score       = null;
    public $home_penalties   = null;
    public $away_penalties   = null;
    public $status           = 'ACTIVO';

    public $playingFields = [];
    public $participants  = [];
    public $refereeFees   = [];
    public $referee_fee_type;

    public $availabilityChecked   = false;
    public $availabilityConflicts = [];
    public $showAvailabilityModal = false;
    public $showAvailability      = false;
    public $availableTimeSlots    = [];
    public $timeInterval          = 60;
    public $availabilityFilter    = 'all';

    public function rules()
    {
        $request = new StoreTournamentMatchRequest();
        $request->merge($this->only([
            'home_participant_type',
            'away_participant_type'
        ]));
        return $request->rules();
    }
    public function messages()
    {
        return (new StoreTournamentMatchRequest())->messages();
    }

    public function mount(Tournament $tournament)
    {
        $this->authorize('create', TournamentMatch::class);
        $this->tournament = $tournament;
        $this->match_date = now()->format('Y-m-d');

        $this->playingFields = PlayingField::where('is_active', true)
            ->forUserComplexRelated()
            ->orderBy('name')
            ->get();

        $this->refereeFees = system_config_group('referee_fees');

        $this->loadParticipants();
    }

    private function loadParticipants()
    {
        $this->participants = TournamentRegistration::query()
            ->where('tournament_id', $this->tournament->id)
            ->where('is_active', true)
            ->where(function ($query) {
                $query
                    ->whereNotNull('service_sale_id') // equipos pagados
                    ->orWhereNull('team_id');         // grupos
            })
            ->with(['team:id,name', 'group:id,name'])
            ->get();
    }

    public function updatedHomeParticipantId($value)
    {
        if ($value) {
            $participant = $this->participants->first(
                fn ($p) => $p->participant_id === $value
            );

            if ($participant) {
                $this->home_participant_type = $participant->participant_type;
            }
        }
    }

    public function updatedAwayParticipantId($value)
    {
        if ($value) {
            $participant = $this->participants->first(
                fn ($p) => $p->participant_id === $value
            );

            if ($participant) {
                $this->away_participant_type = $participant->participant_type;
            }
        }
    }

    public function openAvailabilityModal()
    {
        if (!$this->playing_field_id || !$this->match_date) {
            session()->flash('error', 'Selecciona una cancha y fecha primero');
            return;
        }

        $this->loadAvailableSlots();
        $this->showAvailabilityModal = true;
    }

    public function closeAvailabilityModal()
    {
        $this->showAvailabilityModal = false;
    }

    public function selectTimeSlot($startTime, $endTime)
    {
        $this->start_time = $startTime;
        $this->end_time = $endTime;
        $this->showAvailabilityModal = false;
    }

    public function loadAvailableSlots()
    {
        if (!$this->playing_field_id || !$this->match_date) {
            $this->resetAvailability();
            return;
        }

        $slots = $this->getAvailableTimeSlots(
            $this->playing_field_id,
            $this->match_date,
            $this->timeInterval
        );

        $this->availableTimeSlots = $slots;
        $this->showAvailability = true;
    }

    public function updatedPlayingFieldId()
    {
        $this->start_time = null;
        $this->end_time = null;
        $this->resetAvailability();
    }

    public function updatedMatchDate()
    {
        $this->start_time = null;
        $this->end_time = null;
        $this->resetAvailability();
    }

    public function setAvailabilityFilter($filter)
    {
        $this->availabilityFilter = $filter;
    }

    public function updatedTimeInterval()
    {
        if ($this->showAvailabilityModal) {
            $this->loadAvailableSlots();
        }
    }

    private function resetAvailability()
    {
        $this->availableTimeSlots = [];
        $this->showAvailability = false;
    }

    public function checkAvailability()
    {
        $availability = $this->checkFieldAvailability(
            $this->playing_field_id,
            $this->match_date,
            $this->start_time,
            $this->end_time
        );
        return $availability;
    }

    public function save()
    {
        $this->validate();
        $availability = $this->checkAvailability();

        if (!$availability['available']) {
            $this->availabilityConflicts = $availability['conflicts'];
            session()->flash('error', 'La cancha no está disponible en el horario seleccionado.');
            return;
        }

        try {
            DB::transaction(function () {
                $data = [
                    'tournament_id'     => $this->tournament->id,
                    'playing_field_id'  => $this->playing_field_id,
                    'matchday'          => $this->matchday,
                    'group'             => $this->group ?: null,
                    'phase'             => $this->phase ?: null,
                    'match_date'        => $this->match_date,
                    'start_time'        => $this->start_time,
                    'end_time'          => $this->end_time,
                    'scheduled_at'      => $this->match_date . ' ' . $this->start_time,
                    'home_score'        => $this->home_score,
                    'away_score'        => $this->away_score,
                    'home_penalties'    => $this->home_penalties,
                    'away_penalties'    => $this->away_penalties,
                    'status'            => $this->status,
                    'created_by'        => Auth::id(),
                    'updated_by'        => Auth::id(),
                ];

                if ($this->home_participant_type === 'team') {
                    $data['home_team_id']  = $this->home_participant_id;
                    $data['home_group_id'] = null;
                } else {
                    $data['home_team_id']  = null;
                    $data['home_group_id'] = $this->home_participant_id;
                }

                if ($this->away_participant_type === 'team') {
                    $data['away_team_id']  = $this->away_participant_id;
                    $data['away_group_id'] = null;
                } else {
                    $data['away_team_id']  = null;
                    $data['away_group_id'] = $this->away_participant_id;
                }

                $match = TournamentMatch::create($data);

                if ($this->referee_fee_type)
                    $service = Service::find($this->referee_fee_type);

                if ($match->home_team_id) {
                    $newFee = TeamMatchRefereeFee::create([
                        'tournament_match_id' => $match->id,
                        'team_id'             => $match->home_team_id,
                        'amount'              => $service->price,
                        'service_id'          => $service->id,
                        'status'              => 'PENDIENTE',
                        'created_by'          => Auth::id(),
                        'updated_by'          => Auth::id(),
                    ]);

                    $after = $newFee->toArray();
                    $newFee->audit('match_referee_fees.create', null, $after, true);
                }

                if ($match->away_team_id) {
                    $newFee = TeamMatchRefereeFee::create([
                        'tournament_match_id' => $match->id,
                        'team_id'             => $match->away_team_id,
                        'amount'              => $service->price,
                        'service_id'          => $service->id,
                        'status'              => 'PENDIENTE',
                        'created_by'          => Auth::id(),
                        'updated_by'          => Auth::id(),
                    ]);

                    $after = $newFee->toArray();
                    $newFee->audit('match_referee_fees.create', null, $after, true);
                }

                $after = $match->toArray();
                $match->audit('tournament_matches.create', null, $after, true);

                session()->flash('success', 'Partido creado exitosamente.');
            });

            return redirect()->route('tournament-matches.index', $this->tournament->id);

        } catch (\Throwable $e) {
            if (isset($match)) {
                $match->audit('tournament_matches.create', null, null, false, $e->getMessage());
            }
            session()->flash('error', 'Error al crear el partido: ' . $e->getMessage());
        }
        return redirect()->route('tournament-matches.index', $this->tournament->id);
    }

    public function render()
    {
        return view('livewire.tournament-matches.create', [
            'participants'  => $this->participants,
            'playingFields' => $this->playingFields,
            'refereeFees'   => $this->refereeFees,
        ])->layout('layouts.app');
    }
}
