<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePlayingFieldRequest extends FormRequest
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
            'name'                    => 'required|string|max:255',
            'complex_id'              => 'required|exists:complexes,id',
            'selectedBusinessUnits'   => 'required|array|min:1',
            'selectedBusinessUnits.*' => 'exists:business_units,id',
            'is_active'               => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'                  => 'El nombre es obligatorio.',
            'name.string'                    => 'El nombre debe ser una cadena de texto.',
            'name.max'                       => 'El nombre no debe exceder los 255 caracteres.',
            'complex_id.required'            => 'El complejo es obligatorio.',
            'complex_id.exists'              => 'El complejo seleccionado no es válido.',
            'selectedBusinessUnits.required' => 'Debe seleccionar al menos una unidad de negocio.',
            'selectedBusinessUnits.array'    => 'Las unidades de negocio deben ser un arreglo.',
            'selectedBusinessUnits.min'      => 'Debe seleccionar al menos una unidad de negocio.',
            'selectedBusinessUnits.*.exists' => 'Una o más unidades de negocio seleccionadas no son válidas.',
            'is_active.boolean'              => 'El campo activo debe ser verdadero o falso.',
        ];
    }
}
