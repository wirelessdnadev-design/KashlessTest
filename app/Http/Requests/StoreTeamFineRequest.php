<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeamFineRequest extends FormRequest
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
            'selectedTeamId' => 'required|exists:teams,id',
            'selectedFineService' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'selectedTeamId.required' => 'Debe seleccionar un equipo.',
            'selectedTeamId.exists' => 'El equipo seleccionado no es válido.',
            'selectedFineService.required' => 'Debe seleccionar un servicio de multa.',
        ];
    }
}
