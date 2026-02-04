<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
class ExportOrganizerTournamentPaymentsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'business_unit_id' => 'nullable|string',
            'tournament_id'    => 'nullable|string',
            'weekday'          => 'nullable|integer|min:1|max:7',
            'start_date'       => 'required|date',
            'end_date'         => 'required|date|after_or_equal:start_date',
        ];
    }

    public function messages(): array
    {
        return [
            'start_date.required'     => 'La fecha de inicio es obligatoria.',
            'end_date.required'       => 'La fecha de finalización es obligatoria.',
            'end_date.after_or_equal' => 'La fecha de finalización debe ser igual o posterior a la fecha de inicio.',
        ];
    }
}
