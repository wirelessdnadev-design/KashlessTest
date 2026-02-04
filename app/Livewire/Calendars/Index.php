<?php

namespace App\Livewire\Calendars;

use Livewire\Component;
use App\Models\FieldRental;
use App\Models\Training;
use App\Models\TournamentMatch;
use App\Models\PlayingField;
use Carbon\Carbon;

/**
 * Componente para mostrar calendario semanal de reservas
 * @package App\Livewire
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-26
 */
class Index extends Component
{
    public $currentDate;
    public $weekDays = [];
    public $events = [];
    public $filter_playing_field = '';
    public $filter_type = '';
    public $timeSlots = [];
    public $startHour;
    public $endHour;

    public function mount()
    {
        $this->authorize('view', TournamentMatch::class);
        $startTime = system_config('business.field_start_time', '07:00');
        $endTime = system_config('business.field_end_time', '23:00');

        $this->startHour = (int) substr($startTime, 0, 2);
        $this->endHour = (int) substr($endTime, 0, 2);

        if ($this->endHour === 0) {
            $this->endHour = 24;
        }
        $this->currentDate = Carbon::now();
        $this->generateWeek();
        $this->generateTimeSlots();
        $this->loadEvents();
    }

    public function previousWeek()
    {
        $this->currentDate = $this->currentDate->subWeek();
        $this->generateWeek();
        $this->loadEvents();
    }

    public function nextWeek()
    {
        $this->currentDate = $this->currentDate->addWeek();
        $this->generateWeek();
        $this->loadEvents();
    }

    public function goToToday()
    {
        $this->currentDate = Carbon::now();
        $this->generateWeek();
        $this->loadEvents();
    }

    public function updatedFilterPlayingField()
    {
        $this->loadEvents();
    }

    public function updatedFilterType()
    {
        $this->loadEvents();
    }

    public function generateWeek()
    {
        $startOfWeek = $this->currentDate->copy()->startOfWeek();

        $this->weekDays = [];
        for ($i = 0; $i < 7; $i++) {
            $day = $startOfWeek->copy()->addDays($i);
            $this->weekDays[] = [
                'date'    => $day->format('Y-m-d'),
                'day'     => $day->day,
                'dayName' => $day->locale('es')->isoFormat('dddd'),
                'isToday' => $day->isToday(),
            ];
        }
    }

    public function generateTimeSlots()
    {
        $this->timeSlots = [];
        for ($hour = $this->startHour; $hour <= $this->endHour; $hour++) {
            $this->timeSlots[] = sprintf('%02d:00', $hour);
        }
    }

    public function loadEvents()
    {
        $startOfWeek = Carbon::parse($this->weekDays[0]['date'])->startOfDay();
        $endOfWeek   = Carbon::parse($this->weekDays[6]['date'])->endOfDay();

        $this->events = [];

        if (!$this->filter_type || $this->filter_type === 'rental') {
            $rentals = FieldRental::with(['customer', 'playingField'])
                ->whereBetween('date', [$startOfWeek, $endOfWeek])
                ->whereNot('status', 'CANCELADO')
                ->whereHas('playingField', function ($q) {
                    $q->forUserComplexRelated();
                })
                ->when($this->filter_playing_field, fn($q) => $q->where('playing_field_id', $this->filter_playing_field)
                )
                ->get();

            foreach ($rentals as $rental) {
                $this->events[] = [
                    'id'         => $rental->id,
                    'type'       => 'rental',
                    'title'      => $rental->customer->full_name ?? 'Sin cliente',
                    'date'       => $rental->date->format('Y-m-d'),
                    'start_time' => Carbon::parse($rental->start_time)->format('H:i'),
                    'end_time'   => Carbon::parse($rental->end_time)->format('H:i'),
                    'start_hour' => Carbon::parse($rental->start_time)->hour,
                    'duration'   => Carbon::parse($rental->start_time)->diffInMinutes(Carbon::parse($rental->end_time)),
                    'field'      => $rental->playingField->name ?? '-',
                    'status'     => $rental->status,
                    'color'      => 'purple',
                ];
            }
        }

        if (!$this->filter_type || $this->filter_type === 'training') {
            $trainings = Training::with(['group', 'playingField'])
                ->whereBetween('training_date', [$startOfWeek, $endOfWeek])
                ->whereNot('status', 'CANCELADO')
                ->whereHas('playingField', function ($q) {
                    $q->forUserComplexRelated();
                })
                ->when($this->filter_playing_field, fn($q) => $q->where('playing_field_id', $this->filter_playing_field)
                )
                ->get();

            foreach ($trainings as $training) {
                $this->events[] = [
                    'id'         => $training->id,
                    'type'       => 'training',
                    'title'      => $training->group->name ?? 'Sin grupo',
                    'date'       => $training->training_date->format('Y-m-d'),
                    'start_time' => Carbon::parse($training->start_time)->format('H:i'),
                    'end_time'   => Carbon::parse($training->end_time)->format('H:i'),
                    'start_hour' => Carbon::parse($training->start_time)->hour,
                    'duration'   => Carbon::parse($training->start_time)->diffInMinutes(Carbon::parse($training->end_time)),
                    'field'      => $training->playingField->name ?? '-',
                    'status'     => $training->status,
                    'color'      => 'blue',
                ];
            }
        }

        if (!$this->filter_type || $this->filter_type === 'match') {
            $matches = TournamentMatch::with(['tournament', 'homeTeam', 'awayTeam', 'homeGroup', 'awayGroup', 'playingField'])
                ->whereBetween('match_date', [$startOfWeek, $endOfWeek])
                ->whereNot('status', 'CANCELADO')
                ->whereHas('playingField', function ($q) {
                    $q->forUserComplexRelated();
                })
                ->when($this->filter_playing_field, fn($q) => $q->where('playing_field_id', $this->filter_playing_field)
                )
                ->get();

            foreach ($matches as $match) {
                $homeTeamName = $match->home_team_id
                    ? $match->homeTeam->name
                    : $match->homeGroup->name;

                $awayTeamName = $match->away_team_id
                    ? $match->awayTeam->name
                    : $match->awayGroup->name;

                $this->events[] = [
                    'id'         => $match->id,
                    'type'       => 'match',
                    'title'      => "{$homeTeamName} vs {$awayTeamName}",
                    'date'       => $match->match_date->format('Y-m-d'),
                    'start_time' => Carbon::parse($match->start_time)->format('H:i'),
                    'end_time'   => Carbon::parse($match->end_time)->format('H:i'),
                    'start_hour' => Carbon::parse($match->start_time)->hour,
                    'duration'   => Carbon::parse($match->start_time)->diffInMinutes(Carbon::parse($match->end_time)),
                    'field'      => $match->playingField->name ?? '-',
                    'status'     => $match->status,
                    'color'      => 'orange',
                ];
            }
        }
    }

    public function getEventForSlot($date, $hour)
    {
        return collect($this->events)
            ->where('date', $date)
            ->where('start_hour', $hour)
            ->first();
    }

    public function getEventStartingInSlot($date, $hour)
    {
        return collect($this->events)
            ->where('date', $date)
            ->first(function($event) use ($hour) {
                $startTime = Carbon::parse($event['start_time']);
                return $startTime->hour === $hour;
            });
    }

    public function isSlotOccupied($date, $hour)
    {
        return collect($this->events)
            ->where('date', $date)
            ->filter(function ($event) use ($hour) {
                $startHour = $event['start_hour'];
                $endHour = $startHour + ceil($event['duration'] / 60);
                return $hour >= $startHour && $hour < $endHour;
            })
            ->isNotEmpty();
    }

    public function getEventDisplayData($event, $heightPerHour = 80)
    {
        $startTime = Carbon::parse($event['start_time']);
        $endTime = Carbon::parse($event['end_time']);
        $durationMinutes = $startTime->diffInMinutes($endTime);

        $minuteOffset = $startTime->minute;
        $topOffset = ($minuteOffset / 60) * $heightPerHour;

        $eventHeight = ($durationMinutes / 60) * $heightPerHour;

        return [
            'topOffset' => $topOffset + 8,
            'height' => $eventHeight - 16,
        ];
    }

    public function render()
    {
        $playingFields = PlayingField::forUserComplexRelated()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $weekStart = Carbon::parse($this->weekDays[0]['date']);
        $weekEnd = Carbon::parse($this->weekDays[6]['date']);
        $monthYear = $weekStart->locale('es')->isoFormat('MMMM YYYY');

        return view('livewire.calendars.index', [
            'playingFields' => $playingFields,
            'monthYear' => $monthYear,
            'weekStart' => $weekStart,
            'weekEnd' => $weekEnd,
        ])->layout('layouts.app');
    }
}
