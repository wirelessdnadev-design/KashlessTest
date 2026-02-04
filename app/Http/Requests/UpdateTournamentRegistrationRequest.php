<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\TournamentRegistration;
use App\Models\Tournament;

class UpdateTournamentRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tournament     = Tournament::find($this->tournament_id);
        $isInternal     = $tournament && $tournament->type === 'INTERNO';
        $registrationId = $this->registration_id;

        $rules = [
            'tournament_id'     => 'required|exists:tournaments,id',
            'registration_date' => 'required|date',
            'fixed_weekday'     => 'nullable|integer|min:1|max:7',
            'fixed_time'        => 'nullable|date_format:H:i',
            'had_rest'          => 'boolean',
        ];

        if ($isInternal && $this->registration_type === 'group') {
            $rules['group_id'] = ['required', 'exists:groups,id',
                function ($attribute, $value, $fail) use ($registrationId) {
                    $exists = TournamentRegistration::where('tournament_id', $this->tournament_id)
                        ->where('group_id', $value)
                        ->where('id', '!=', $registrationId)
                        ->exists();

                    if ($exists)
                        $fail('Este grupo ya está inscrito en el torneo.');
                },
            ];
            $rules['team_id'] = 'nullable|exists:teams,id';
        } else {
            $rules['team_id'] = ['required', 'exists:teams,id',
                function ($attribute, $value, $fail) use ($registrationId) {
                    $exists = TournamentRegistration::where('tournament_id', $this->tournament_id)
                        ->where('team_id', $value)
                        ->where('id', '!=', $registrationId)
                        ->exists();

                    if ($exists)
                        $fail('Este equipo ya está inscrito en el torneo.');
                },
            ];
            $rules['group_id'] = 'nullable|exists:groups,id';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'tournament_id.required'     => 'El torneo es obligatorio.',
            'team_id.required'           => 'El equipo es obligatorio.',
            'team_id.exists'             => 'El equipo seleccionado no es válido.',
            'group_id.required'          => 'El grupo es obligatorio.',
            'group_id.exists'            => 'El grupo seleccionado no es válido.',
            'registration_date.required' => 'La fecha de inscripción es obligatoria.',
            'fixed_weekday.min'          => 'El día de la semana debe estar entre 1 y 7.',
            'fixed_weekday.max'          => 'El día de la semana debe estar entre 1 y 7.',
            'fixed_time.date_format'     => 'La hora debe tener el formato HH:MM.',
        ];
    }
}
