<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateConcessionRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para hacer esta petición.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'store_number' => 'nullable|integer|min:1|max:99999999',
            'phone' => 'nullable|digits:10|numeric|min:1000000000|max:9999999999',
            'complex_id' => 'required|exists:complexes,id',
            'concession_type_id' => 'nullable|exists:concession_types,id',
            'logo_url' => 'nullable|image|max:5120',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Mensajes de validación personalizados.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es requerido.',
            'name.max' => 'El nombre no debe exceder los 255 caracteres.',
            'complex_id.required' => 'El complejo es requerido.',
            'complex_id.exists' => 'El complejo seleccionado no es válido.',
            'concession_type_id.exists' => 'El tipo de concesión seleccionado no es válido',
            'phone.required' => 'El número de teléfono es requerido.',
            'phone.digits' => 'El número de teléfono debe tener exactamente 10 dígitos.',
            'phone.numeric' => 'El número de teléfono debe contener solo números.',
            'phone.min' => 'El número de teléfono debe tener exactamente 10 dígitos.',
            'phone.max' => 'El número de teléfono debe tener exactamente 10 dígitos.',
            'logo_url.image' => 'El archivo debe ser una imagen.',
            'logo_url.max' => 'La imagen no debe ser mayor a 5MB.',
        ];
    }

    /**
     * Nombres personalizados de atributos para mensajes de error.
     */
    public function attributes(): array
    {
        return [
            'name' => 'nombre',
            'store_number' => 'número de local',
            'phone' => 'número de teléfono',
            'complex_id' => 'complejo',
            'concession_type_id' => 'tipo de concesión',
            'logo_url' => 'logo',
            'is_active' => 'estado',
        ];
    }
}
