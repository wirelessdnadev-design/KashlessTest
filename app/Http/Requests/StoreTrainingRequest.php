<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTrainingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'group_id'         => ['required', 'string','exists:groups,id'],
            'training_date'    => ['required', 'date', 'after_or_equal:today'],
            'start_time'       => ['required', 'date_format:H:i'],
            'end_time'         => ['required', 'date_format:H:i'],
            'playing_field_id' => ['required', 'string','exists:playing_fields,id'],
            'status'           => ['required', 'in:PROGRAMADO,COMPLETADO,CANCELADO'],
        ];
    }

    public function messages(): array
    {
        return [
            'group_id.required'            => 'El grupo es requerido.',
            'group_id.exists'              => 'El grupo seleccionado no es válido o está inactivo.',
            'training_date.required'       => 'La fecha es requerida.',
            'training_date.date'           => 'La fecha debe ser válida.',
            'training_date.after_or_equal' => 'La fecha debe ser hoy o posterior.',
            'start_time.required'          => 'La hora de inicio es requerida.',
            'start_time.date_format'       => 'La hora de inicio debe tener formato HH:MM.',
            'end_time.required'            => 'La hora de fin es requerida.',
            'end_time.date_format'         => 'La hora de fin debe tener formato HH:MM.',
            'playing_field_id.required'    => 'La cancha es requerida.',
            'playing_field_id.exists'      => 'La cancha seleccionada no es válida o está inactiva.',
            'status.required'              => 'El estado es requerido.',
            'status.in'                    => 'El estado debe ser PROGRAMADO, COMPLETADO o CANCELADO.',
        ];
    }
}
