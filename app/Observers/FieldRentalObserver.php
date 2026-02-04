<?php

namespace App\Observers;

use App\Models\FieldRental;
use App\Services\Notifications\NotificationDispatcher;
use Carbon\Carbon;

/**
 * Observador para el modelo FieldRental
 *
 * @package App\Observers
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-30
 */

class FieldRentalObserver
{
    public function __construct(protected NotificationDispatcher $dispatcher) {}

    public function created(FieldRental $rental)
    {
        $rental->load(['customer', 'playingField']);

        $startTime = Carbon::parse($rental->start_time);
        $endTime = Carbon::parse($rental->end_time);
        $durationMinutes = $startTime->diffInMinutes($endTime);

        $this->dispatcher->dispatch(
            'field_rental_created',
            [
                'nombre_cliente'   => $rental->customer->full_name,
                'cancha'           => $rental->playingField->name,
                'fecha'            => $rental->date->format('d/m/Y'),
                'folio'            => $rental->id,
                'hora_inicio'      => Carbon::parse($rental->start_time)->format('H:i'),
                'hora_fin'         => Carbon::parse($rental->end_time)->format('H:i'),
                'duracion_minutos' => $durationMinutes,
            ],
              $rental->customer->email ?? null,
             $rental->customer->phone ?? null
        );
    }
}
