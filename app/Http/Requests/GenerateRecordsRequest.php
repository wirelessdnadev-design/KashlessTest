<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GenerateRecordsRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'selectedStudents'       => 'required|array|min:1',
            'selectedStudents.*'     => 'exists:kids,id',
            'generateReinscriptions' => 'boolean',
            'generateMonthlies'      => 'boolean',
            'generateCredentials'    => 'boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'selectedStudents.required' => 'Debes seleccionar al menos un alumno.',
            'selectedStudents.min'      => 'Debes seleccionar al menos un alumno.',
            'selectedStudents.*.exists' => 'Uno o más alumnos seleccionados no son válidos.',
        ];
    }
}
