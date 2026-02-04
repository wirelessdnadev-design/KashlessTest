<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateConcessionTypeRequest extends FormRequest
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
        $id = $this->concessionTypeId;
        return [
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('concession_types', 'name')->ignore($id),
            ],
            'is_active' => 'boolean',
        ];
    }
    public function attributes(): array
    {
        return [
            'name' => 'nombre',
            'is_active' => 'estado',
        ];
    }
    public function messages()
    {
        return [
            'name.required' => 'El :attribute es obligatorio.',
            'name.string' => 'El :attribute debe ser una cadena de texto.',
            'name.max' => 'El :attribute no debe exceder los :max caracteres.',
            'name.unique' => 'El tipo de concesión con este nombre ya existe.',
        ];
    }
}
