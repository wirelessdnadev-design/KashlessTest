<?php

namespace App\Livewire\TournamentMatches;

use App\Http\Requests\UpdateTournamentMatchRequest;
use App\Models\Service;
use App\Models\TeamMatchRefereeFee;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use App\Models\PlayingField;
use App\Models\TournamentRegistration;
use App\Traits\ValidatesFieldAvailability;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

/**
 * Componente para editar partidos de un torneo
 * el cual permite modificar detalles del partido(fecha, hora, equipos, marcador, etc.)
 * y verificar la disponibilidad de la cancha seleccionada.
 * además, maneja la validación y actualización del partido en la base de datos.
 * realiza auditoría de cambios y maneja errores durante la actualización.
 *
 * @package App\Livewire\TournamentMatches
 * @author Julio Flores
 * @version 1.0.0
 * @date 30-12-2025
 */
class Edit extends Component
{
    use ValidatesFieldAvailability;

    public Tournament $tournament;
    public TournamentMatch $match;

    public $home_participant_id = '';
    public $away_participant_id = '';

    public $home_participant_type = '';
    public $away_participant_type = '';

    public $matchId;
    public $playing_field_id      = '';
    public $matchday              = 1;
    public $group                 = '';
    public $phase                 = '';
    public $match_date            = '';
    public $start_time            = '';
    public $end_time              = '';
    public $home_score            = null;
    public $away_score            = null;
    public $home_penalties        = null;
    public $away_penalties        = null;
    public $status                = 'ACTIVO';

    public $playingFields         = [];
    public $participants          = [];
    public $refereeFees           = [];
    public $service;
    public $referee_fee_type;

    public $showAvailabilityModal = false;
    public $showAvailability      = false;
    public $availableTimeSlots    = [];
    public $timeInterval          = 60;
    public $availabilityFilter    = 'all';

    public function rules()
    {
        $request =  new UpdateTournamentMatchRequest();
        $request->merge($this->only([
            'home_participant_type',
            'away_participant_type'
        ]));
        return $request->rules();
    }

    public function messages()
    {
        return (new UpdateTournamentMatchRequest())->messages();
    }
    public function mount(Tournament $tournament, TournamentMatch $match)
    {
        $this->authorize('update', $match);

        $this->tournament       = $tournament;
        $this->match            = $match;

        $this->matchId          = $match->id;
        $this->playing_field_id = $match->playing_field_id;
        $this->matchday         = $match->matchday;
        $this->group            = $match->group;
        $this->phase            = $match->phase;
        $this->match_date       = $match->match_date->format('Y-m-d');
        $this->start_time       = substr($match->start_time, 0, 5);
        $this->end_time         = substr($match->end_time, 0, 5);
        $this->home_score       = $match->home_score;
        $this->away_score       = $match->away_score;
        $this->home_penalties   = $match->home_penalties;
        $this->away_penalties   = $match->away_penalties;
        $this->status           = $match->status;

        if ($match->home_team_id) {
            $this->home_participant_id   = $match->home_team_id;
            $this->home_participant_type = 'team';
        } else {
            $this->home_participant_id   = $match->home_group_id;
            $this->home_participant_type = 'group';
        }

        if ($match->away_team_id) {
            $this->away_participant_id   = $match->away_team_id;
            $this->away_participant_type = 'team';
        } else {
            $this->away_participant_id   = $match->away_group_id;
            $this->away_participant_type = 'group';
        }

        $this->playingFields = PlayingField::where('is_active', true)
            ->forUserComplexRelated()
            ->orderBy('name')
            ->get();

        $this->refereeFees = system_config_group('referee_fees');

        $teamMatchReferee = TeamMatchRefereeFee::where('tournament_match_id', $this->match->id)->first();
        if ($teamMatchReferee && $teamMatchReferee->service) {
            $this->service = $teamMatchReferee->service;
            $this->referee_fee_type = $teamMatchReferee->service->id;
        } else {
            $this->referee_fee_type = null;
        }

        $this->loadParticipants();
    }

    private function loadParticipants()
    {
        $this->participants = TournamentRegistration::query()
            ->where('tournament_id', $this->tournament->id)
            ->where('is_active', true)
            ->where(function ($query) {
                $query
                    ->whereNotNull('service_sale_id')    // equipos pagados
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
            $this->timeInterval,
            $this->matchId,
            'match'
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
        $this->showAvailability   = false;
    }

    private function syncRefereeFee(TournamentMatch $match, ?string $oldTeamId, ?string $newTeamId, ?Service $service): void
    {
        $existingFee = TeamMatchRefereeFee::where('tournament_match_id', $match->id)
            ->where('team_id', $oldTeamId)
            ->first();

        if ($service && $oldTeamId && $newTeamId) {
            if ($oldTeamId === $newTeamId && $existingFee) {
                $existingFee->update([
                    'amount'     => $service->price,
                    'service_id' => $service->id,
                    'updated_by' => Auth::id(),
                ]);
                return;
            }

            if ($oldTeamId !== $newTeamId && $existingFee) {
                $existingFee->update([
                    'team_id'    => $newTeamId,
                    'amount'     => $service->price,
                    'service_id' => $service->id,
                    'updated_by' => Auth::id(),
                ]);
                return;
            }
        }

        if ($oldTeamId && !$newTeamId && $existingFee) {
            $existingFee->delete();
            return;
        }

        if ($service && !$oldTeamId && $newTeamId) {
            TeamMatchRefereeFee::create([
                'tournament_match_id' => $match->id,
                'team_id'             => $newTeamId,
                'amount'              => $service->price,
                'service_id'          => $service->id,
                'status'              => 'PENDIENTE',
                'created_by'          => Auth::id(),
                'updated_by'          => Auth::id(),
            ]);
        }
    }


    public function update()
    {
        $this->validate();

        $availability = $this->checkFieldAvailability(
            $this->playing_field_id,
            $this->match_date,
            $this->start_time,
            $this->end_time,
            $this->matchId,
            'match'
        );

        if (!$availability['available']) {
            $conflicts = collect($availability['conflicts'])
                ->map(fn($c) => "{$c['type']}: {$c['time']}")
                ->join(', ');

            session()->flash('error', "Conflicto de horario: {$conflicts}");
            return;
        }

        try {
            DB::transaction(function () {
                if ($this->home_participant_type === 'team' || $this->away_participant_type === 'team') {
                    $service = Service::find($this->referee_fee_type);
                }
                else{
                    $service = null;
                }
                $before = $this->match->toArray();

                $oldHomeTeamId = $this->match->home_team_id;
                $oldAwayTeamId = $this->match->away_team_id;

                $data = [
                    'tournament_id'    => $this->tournament->id,
                    'playing_field_id' => $this->playing_field_id,
                    'matchday'         => $this->matchday,
                    'group'            => $this->group ?: null,
                    'phase'            => $this->phase ?: null,
                    'match_date'       => $this->match_date,
                    'start_time'       => $this->start_time,
                    'end_time'         => $this->end_time,
                    'scheduled_at'     => $this->match_date . ' ' . $this->start_time,
                    'home_score'       => $this->home_score,
                    'away_score'       => $this->away_score,
                    'home_penalties'   => $this->home_penalties,
                    'away_penalties'   => $this->away_penalties,
                    'status'           => $this->status,
                    'updated_by'       => Auth::id(),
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

                $this->match->update($data);

                $this->syncRefereeFee(
                    match: $this->match,
                    oldTeamId: $oldHomeTeamId,
                    newTeamId: $this->match->home_team_id,
                    service: $service
                );

                $this->syncRefereeFee(
                    match: $this->match,
                    oldTeamId: $oldAwayTeamId,
                    newTeamId: $this->match->away_team_id,
                    service: $service
                );

                $after = $this->match->fresh()->toArray();
                $this->match->audit('tournament_matches.update', $before, $after, true);

                session()->flash('success', 'Partido actualizado exitosamente.');
            });

            return redirect()->route('tournament-matches.index', $this->tournament->id);

        } catch (\Throwable $e) {
            if (isset($this->match))
                $this->match->audit('tournament_matches.update', null, null, false, $e->getMessage());
            session()->flash('error', 'Error al actualizar el partido');
        }
        return redirect()->route('tournament-matches.index', $this->tournament->id);
    }

    public function render()
    {
        return view('livewire.tournament-matches.edit', [
            'participants'  => $this->participants,
            'playingFields' => $this->playingFields,
        ])->layout('layouts.app');
    }
}
