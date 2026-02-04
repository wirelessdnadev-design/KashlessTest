<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTournamentMatchRequest extends FormRequest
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
            'home_participant_id'   => 'required',
            'away_participant_id'   => 'required|different:home_participant_id',
            'home_participant_type' => 'required|in:team,group',
            'away_participant_type' => 'required|in:team,group',
            'playing_field_id'      => 'required|exists:playing_fields,id',
            'matchday'              => 'required|integer|min:1',
            'group'                 => 'nullable|string|max:10',
            'phase'                 => 'nullable|string|max:50',
            'referee_fee_type'      => [
                function ($attribute, $value, $fail) {
                    if (!$value && $this->home_participant_type === 'team' || !$value && $this->away_participant_type === 'team') {
                        $fail('Debe seleccionar el tipo de arbitraje.');
                    }
                },
            ],
            'match_date'            => 'required|date',
            'start_time'            => 'required|date_format:H:i',
            'end_time'              => 'required|date_format:H:i|after:start_time',
            'home_score'            => 'nullable|integer|min:0',
            'away_score'            => 'nullable|integer|min:0',
            'home_penalties'        => 'nullable|integer|min:0',
            'away_penalties'        => 'nullable|integer|min:0',
            'status'                => 'required|in:ACTIVO,FINALIZADO,CANCELADO',
        ];
    }
    public function messages(): array
    {
        return [
            'home_participant_id.required'  => 'El participante local es obligatorio.',
            'away_participant_id.required'  => 'El participante visitante es obligatorio.',
            'away_participant_id.different' => 'El participante visitante debe ser diferente al local.',
            'playing_field_id.required'     => 'La cancha es obligatoria.',
            'matchday.required'             => 'La jornada es obligatoria.',
            'match_date.required'           => 'La fecha del partido es obligatoria.',
            'start_time.required'           => 'La hora de inicio es obligatoria.',
            'end_time.required'             => 'La hora de fin es obligatoria.',
            'end_time.after'                => 'La hora de fin debe ser posterior a la hora de inicio.',
            'status.required'               => 'El estado es obligatorio.',
        ];
    }
}
