<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreComplexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Define las reglas de validación para la creación de un complejo.
     *
     * Estas reglas se aplican al crear un nuevo registro de complejo desde el formulario
     * y aseguran que los datos enviados cumplan con los formatos y restricciones requeridas.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>.
     */
    /**
     * 23/10/2025
     * Ian Labrada
     * se agregoron los mensajes de validacion
     */

    public function rules(): array
    {
        return [
            'name'      => 'required|string|max:255|unique:complexes,name',
            'code'      => 'nullable|string|max:32|unique:complexes,code',
            'slug'      => 'required|string|max:255|unique:complexes,slug',
            'phone'     => 'nullable|string|max:11',
            'address'   => 'nullable|string|max:255',
            'email'     => 'nullable|email|max:255',
            'tax'       => 'required|numeric|min:0|max:999',
            'is_active' => 'boolean',
            'logo'      => 'nullable|image||mimes:jpg,png|max:5024',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del complejo es obligatorio.',
            'name.unique'   => 'El nombre del complejo ya está registrado.',
            'code.unique'   => 'El código del complejo ya está registrado.',
            'slug.required' => 'El slug del complejo es obligatorio.',
            'slug.unique'   => 'El slug del complejo ya está registrado.',
            'email.max'     => 'El correo electrónico no puede exceder 255 caracteres.',
            'email.email'   => 'El correo electrónico debe ser una dirección válida.',
            'address.max'   => 'La dirección no puede exceder 255 caracteres.',
            'phone.max'     => 'El teléfono no puede exceder 11 caracteres.',
            'tax.required'  => 'El campo de IVA es obligatorio.',
            'tax.max'       => 'El valor del IVA no puede ser mayor a 999',
            'tax.min'       => 'El valor del IVA no puede ser menor a 0.',
            'logo.image'    => 'El archivo debe ser una imagen.',
            'logo.max'      => 'La imagen no puede superar 5MB.',
        ];
    }
}
