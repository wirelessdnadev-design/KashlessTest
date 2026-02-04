<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFieldRentalRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_id'      => 'required|exists:customers,id',
            'playing_field_id' => 'required|exists:playing_fields,id',
            'date'             => 'required|date|after_or_equal:today',
            'start_time'       => 'required|date_format:H:i',
            'end_time'         => 'required|date_format:H:i',
            'status'           => 'required|in:PENDIENTE,PROGRAMADO,COMPLETADO,CANCELADO',
            'service_id'       => 'required|exists:services,id',
            'business_unit_id' => 'required|exists:business_units,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_id.required'      => 'Selecciona un cliente',
            'customer_id.exists'        => 'Cliente inválido',
            'playing_field_id.required' => 'Selecciona una cancha',
            'playing_field_id.exists'   => 'Cancha inválida',
            'date.required'             => 'La fecha es obligatoria',
            'date.date'                 => 'Fecha inválida',
            'date.after_or_equal'       => 'La fecha no puede ser anterior a hoy',
            'start_time.required'       => 'La hora de inicio es obligatoria',
            'start_time.date_format'    => 'Formato de hora inválido',
            'end_time.required'         => 'La hora de fin es obligatoria',
            'end_time.date_format'      => 'Formato de hora inválido',
            'end_time.after'            => 'La hora de fin debe ser posterior a la hora de inicio',
            'status.required'           => 'El estado es obligatorio',
            'status.in'                 => 'Estado inválido',
            'service_id'                => 'required|exists:services,id',
            'business_unit_id'          => 'required|exists:business_units,id',
        ];
    }
}
