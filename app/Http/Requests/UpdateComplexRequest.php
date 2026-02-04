<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateComplexRequest extends FormRequest
{
    public $complexId;
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Define las reglas de validación para actualizar un complejo existente.
     *
     * Estas reglas se aplican al actualizar un registro de complejo desde el formulario
     * y aseguran que los datos enviados cumplan con los formatos y restricciones requeridas.
     *
     * A diferencia de la creación, no se valida la unicidad de 'slug' o 'code' aquí,
     * porque eso se maneja dinámicamente en el componente Livewire para ignorar el registro actual.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $id = $this->complexId ?? $this->route('complex');

        return [
            'name'      => 'required|string|max:255|unique:complexes,name,' . $id . ',id',
            'phone'     => 'nullable|string|max:11',
            'address'   => 'nullable|string|max:255',
            'email'     => 'nullable|email|max:255',
            'tax'       => 'required|numeric|min:0|max:999',
            'is_active' => 'boolean',
            'logo'      => 'nullable|image|mimes:jpg,png|max:5024',
        ];
    }

    /**
     * Mensajes de validación personalizados para las reglas definidas.
     *
     * @return array<string, string>
     */

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del complejo es obligatorio.',
            'name.unique'   => 'El nombre del complejo ya está registrado.',
            'name.max'      => 'El nombre del complejo no puede exceder 255 caracteres.',
            'email.max'     => 'El correo electrónico no puede exceder 255 caracteres.',
            'email.email'   => 'El correo electrónico debe ser una dirección válida.',
            'address.max'   => 'La dirección no puede exceder 255 caracteres.',
            'phone.max'     => 'El teléfono no puede exceder 11 caracteres.',
            'tax.required'  => 'El campo de IVA es obligatorio.',
            'tax.max'       => 'El valor del IVA no puede ser mayor a 999.',
            'tax.min'       => 'El valor del IVA no puede ser menor a 0.',
            'logo.image'    => 'El archivo debe ser una imagen.',
            'logo.max'      => 'La imagen no puede superar 5MB.',
        ];
    }
}
