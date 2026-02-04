<?php

namespace App\Traits;

use App\Models\Training;
use App\Models\FieldRental;
use App\Models\TournamentMatch;
use Carbon\Carbon;

/**
 * Trait para validar disponibilidad de canchas
 * Evita conflictos entre entrenamientos, rentas y partidos
 * @package App\Traits
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-10
 */
trait ValidatesFieldAvailability
{

    /**
     * Verificar si una cancha está disponible en un horario específico
     *
     * @param string $playingFieldId ID de la cancha
     * @param string $date Fecha (Y-m-d)
     * @param string $startTime Hora inicio (H:i)
     * @param string $endTime Hora fin (H:i)
     * @param string|null $excludeId ID del registro actual (para edición)
     * @param string|null $excludeType Tipo del registro a excluir ('training', 'rental', 'match')
     * @return array ['available' => bool, 'conflicts' => array]
     */
    public function checkFieldAvailability(
        string $playingFieldId,
        string $date,
        string $startTime,
        string $endTime,
        ?string $excludeId = null,
        ?string $excludeType = null
    ): array {
        $conflicts = [];

        $requestStart = Carbon::parse("$date $startTime");
        $requestEnd = Carbon::parse("$date $endTime");

        if ($excludeType !== 'training') {
            $trainingConflicts = Training::where('playing_field_id', $playingFieldId)
                ->where('training_date', $date)
                ->whereIn('status', ['PROGRAMADO', 'COMPLETADO'])
                ->when($excludeId && $excludeType === 'training', fn($q) => $q->where('id', '!=', $excludeId))
                ->get()
                ->filter(function ($training) use ($requestStart, $requestEnd, $date) {
                    $trainingStart = Carbon::parse("$date {$training->start_time}");
                    $trainingEnd = Carbon::parse("$date {$training->end_time}");
                    return $this->timesOverlap($requestStart, $requestEnd, $trainingStart, $trainingEnd);
                });

            foreach ($trainingConflicts as $conflict) {
                $conflicts[] = [
                    'type' => 'Entrenamiento',
                    'reference' => $conflict->group->name ?? 'Sin grupo',
                    'time' => substr($conflict->start_time, 0, 5) . ' - ' . substr($conflict->end_time, 0, 5),
                    'status' => $conflict->status
                ];
            }
        }

        if ($excludeType !== 'rental') {
            $rentalConflicts = FieldRental::where('playing_field_id', $playingFieldId)
                ->where('date', $date)
                ->whereIn('status', ['PROGRAMADO', 'COMPLETADO', 'PENDIENTE'])
                ->when($excludeId && $excludeType === 'rental', fn($q) => $q->where('id', '!=', $excludeId))
                ->get()
                ->filter(function ($rental) use ($requestStart, $requestEnd, $date) {
                    $rentalStart = Carbon::parse("$date {$rental->start_time}");
                    $rentalEnd = Carbon::parse("$date {$rental->end_time}");
                    return $this->timesOverlap($requestStart, $requestEnd, $rentalStart, $rentalEnd);
                });

            foreach ($rentalConflicts as $conflict) {
                $conflicts[] = [
                    'type' => 'Renta',
                    'reference' => $conflict->customer->name ?? 'Sin cliente',
                    'time' => substr($conflict->start_time, 0, 5) . ' - ' . substr($conflict->end_time, 0, 5),
                    'status' => $conflict->status
                ];
            }
        }

        if ($excludeType !== 'match') {
            $matchConflicts = TournamentMatch::where('playing_field_id', $playingFieldId)
                ->where('match_date', $date)
                ->whereIn('status', ['ACTIVO', 'FINALIZADO'])
                ->when($excludeId && $excludeType === 'match', fn($q) => $q->where('id', '!=', $excludeId))
                ->get()
                ->filter(function ($match) use ($requestStart, $requestEnd, $date) {
                    $matchStart = Carbon::parse("$date {$match->start_time}");
                    $matchEnd = Carbon::parse("$date {$match->end_time}");
                    return $this->timesOverlap($requestStart, $requestEnd, $matchStart, $matchEnd);
                });

            foreach ($matchConflicts as $conflict) {
                $conflicts[] = [
                    'type' => 'Partido',
                    'reference' => ($conflict->homeTeam->name ?? '') . ' vs ' . ($conflict->awayTeam->name ?? ''),
                    'time' => substr($conflict->start_time, 0, 5) . ' - ' . substr($conflict->end_time, 0, 5),
                    'status' => $conflict->status
                ];
            }
        }

        return [
            'available' => empty($conflicts),
            'conflicts' => $conflicts
        ];
    }

    /**
     * Obtener horarios disponibles para una cancha en una fecha específica
     *
     * @param string $playingFieldId
     * @param string $date
     * @param int $durationMinutes Duración mínima del slot
     * @return array
     */
    public function getAvailableTimeSlots(
        string $playingFieldId,
        string $date,
        int $durationMinutes = 60,
        ?string $excludeId = null,
        ?string $excludeType = null
    ): array {
        $startTime = system_config('business.field_start_time', '07:00');
        $endTime = system_config('business.field_end_time', '00:00');

        $dayStart = Carbon::parse("$date $startTime");
        $parsedEnd = Carbon::parse($endTime);

        if ($parsedEnd->format('H:i') === '00:00') {
            $dayEnd = Carbon::parse($date)->addDay()->startOfDay();
        }
        /**
         * Cualquier horario entre 00:01 y la hora de inicio lo convierte a 00:00 siguiente día
         */
        elseif ($parsedEnd->lt(Carbon::parse($startTime))) {
            $dayEnd = Carbon::parse($date)->addDay()->startOfDay();
        }
        /**
         * Horario normal del mismo día
         */
        else {
            $dayEnd = Carbon::parse("$date $endTime");
        }

        $occupiedSlots = [];

        $today = Carbon::today();
        $requestDate = Carbon::parse($date);

        if ($requestDate->isSameDay($today)) {
            $now = Carbon::now();
            if ($now->gt($dayStart)) {
                $dayStart = $now->copy();
                $minutesToAdd = $durationMinutes - ($dayStart->minute % $durationMinutes);
                if ($minutesToAdd < $durationMinutes) {
                    $dayStart->addMinutes($minutesToAdd);
                }
            }
        }

        $trainings = Training::where('playing_field_id', $playingFieldId)
            ->where('training_date', $date)
            ->whereIn('status', ['PROGRAMADO', 'COMPLETADO'])
            ->when($excludeId && $excludeType === 'training', fn($q) => $q->where('id', '!=', $excludeId))
            ->get();

        foreach ($trainings as $training) {
            $start = Carbon::parse("$date {$training->start_time}");
            $end = Carbon::parse("$date {$training->end_time}");

            if ($end->lte($start)) {
                $end->addDay();
            }

            $occupiedSlots[] = [
                'start' => $start,
                'end' => $end,
                'type' => 'Entrenamiento'
            ];
        }

        $rentals = FieldRental::where('playing_field_id', $playingFieldId)
            ->where('date', $date)
            ->whereIn('status', ['PROGRAMADO', 'COMPLETADO', 'PENDIENTE'])
            ->when($excludeId && $excludeType === 'rental', fn($q) => $q->where('id', '!=', $excludeId))
            ->get();

        foreach ($rentals as $rental) {
            $start = Carbon::parse("$date {$rental->start_time}");
            $end = Carbon::parse("$date {$rental->end_time}");

            if ($end->lte($start)) {
                $end->addDay();
            }

            $occupiedSlots[] = [
                'start' => $start,
                'end' => $end,
                'type' => 'Renta'
            ];
        }

        $matches = TournamentMatch::where('playing_field_id', $playingFieldId)
            ->where('match_date', $date)
            ->whereIn('status', ['ACTIVO', 'FINALIZADO'])
            ->when($excludeId && $excludeType === 'match', fn($q) => $q->where('id', '!=', $excludeId))
            ->get();

        foreach ($matches as $match) {
            $start = Carbon::parse("$date {$match->start_time}");
            $end = Carbon::parse("$date {$match->end_time}");

            if ($end->lte($start)) {
                $end->addDay();
            }

            $occupiedSlots[] = [
                'start' => $start,
                'end' => $end,
                'type' => 'Partido'
            ];
        }

        usort($occupiedSlots, fn($a, $b) => $a['start']->timestamp <=> $b['start']->timestamp);

        $availableSlots = [];
        $currentTime = $dayStart->copy();

            foreach ($occupiedSlots as $occupied) {
                while ($currentTime->copy()->addMinutes($durationMinutes)->lte($occupied['start'])) {
                    $slotEnd = $currentTime->copy()->addMinutes($durationMinutes);

                    $availableSlots[] = [
                        'start' => $currentTime->format('H:i'),
                        'end' => $slotEnd->format('H:i'),
                        'duration_minutes' => $durationMinutes
                    ];

                    $currentTime->addMinutes($durationMinutes);
                }

                if ($occupied['end']->gt($currentTime)) {
                    $currentTime = $occupied['end']->copy();
                }
            }

        while ($currentTime->copy()->addMinutes($durationMinutes)->lte($dayEnd)) {
            $slotEnd = $currentTime->copy()->addMinutes($durationMinutes);

            $availableSlots[] = [
                'start' => $currentTime->format('H:i'),
                'end' => $slotEnd->format('H:i'),
                'duration_minutes' => $durationMinutes
            ];

            $currentTime->addMinutes($durationMinutes);
        }

        return [
            'date' => $date,
            'available_slots' => $availableSlots,
            'occupied_slots' => array_map(function($slot) {
                return [
                    'start' => $slot['start']->format('H:i'),
                    'end' => $slot['end']->format('H:i'),
                    'type' => $slot['type']
                ];
            }, $occupiedSlots)
        ];
    }
    /**
     * Verifica si dos rangos de tiempo se traslapan
     *
     * @param Carbon $startA
     * @param Carbon $endA
     * @param Carbon $startB
     * @param Carbon $endB
     * @return bool
     */
    protected function timesOverlap(
        Carbon $startA,
        Carbon $endA,
        Carbon $startB,
        Carbon $endB
    ): bool {
        return $startA < $endB && $endA > $startB;
    }
}
