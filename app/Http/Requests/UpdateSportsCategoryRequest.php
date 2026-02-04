<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSportsCategoryRequest extends FormRequest
{
    public $sportsCategoryId;
    public $business_unit_id;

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
            'name'             => ['required', 'string', 'max:100',],
            'year'             => ['required', 'integer', 'min:1900', 'max:2100',],
            'business_unit_id' => ['required', 'exists:business_units,id',],
            'is_active'        => ['boolean',],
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
            'name.required'             => 'El nombre es obligatorio.',
            'name.string'               => 'El nombre debe ser texto.',
            'name.max'                  => 'El nombre no puede exceder los 100 caracteres.',
            'year.required'             => 'El año es obligatorio.',
            'year.integer'              => 'El año debe ser un número entero.',
            'year.min'                  => 'El año debe ser mayor o igual a 1900.',
            'year.max'                  => 'El año debe ser menor o igual a 2100.',
            'business_unit_id.required' => 'La unidad de negocio es obligatoria.',
            'business_unit_id.exists'   => 'La unidad de negocio seleccionada no es válida.',
            'is_active.boolean'         => 'El estado debe ser verdadero o falso.',
        ];
    }
}
