<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTournamentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name'             => 'required|string|max:100',
            'category_id'      => 'nullable|exists:sports_categories,id',
            'business_unit_id' => 'required|exists:business_units,id',
            'type'             => 'required|in:INTERNO,EXTERNO',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after_or_equal:start_date',
            'status'           => 'required|in:PENDIENTE,ACTIVO,FINALIZADO,CANCELADO',
        ];

        if ($this->type === 'EXTERNO') {
            $rules['customer_id'] = 'required|exists:customers,id';
        } else {
            $rules['customer_id'] = 'nullable|exists:customers,id';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required'             => 'El nombre del torneo es obligatorio.',
            'name.max'                  => 'El nombre no puede exceder 100 caracteres.',
            'customer_id.required'      => 'El cliente es obligatorio para torneos externos.',
            'customer_id.exists'        => 'El cliente seleccionado no es válido.',
            'business_unit_id.required' => 'La unidad de negocio es obligatoria.',
            'type.required'             => 'El tipo de torneo es obligatorio.',
            'start_date.required'       => 'La fecha de inicio es obligatoria.',
            'start_date.date'           => 'La fecha de inicio debe ser una fecha válida.',
            'end_date.required'         => 'La fecha de fin es obligatoria.',
            'end_date.date'             => 'La fecha de fin debe ser una fecha válida.',
            'end_date.after_or_equal'   => 'La fecha de fin debe ser posterior o igual a la fecha de inicio.',
            'status.required'           => 'El estado es obligatorio.',
        ];
    }
}
