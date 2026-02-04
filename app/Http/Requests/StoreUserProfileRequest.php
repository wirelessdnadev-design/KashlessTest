<?php


namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request para validar la creación de un nuevo usuario Xolo.
 *
 * Define las reglas de validación para los campos requeridos y opcionales al registrar un usuario,
 * incluyendo la asignación de roles, complejo, unidad de negocio, concesión y teléfono.
 * Personaliza los mensajes de error para mejorar la experiencia del usuario.
 *
 * Utilizada por controladores y componentes Livewire relacionados al registro de usuario Xolo.
 *
 * @package App\Http\Requests
 * @author Ian Labrada
 * @version 1.0.0
 */
class StoreUserProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'role_id'          => ['required', 'exists:roles,id'],
            'complex_id'       => ['required', 'exists:complexes,id'],
            'business_unit_id' => ['nullable', 'exists:business_units,id'],
            'concession_id'    => ['nullable', 'exists:concessions,id'],
            'phone'            => ['nullable', 'string', 'max:11'],
        ];
    }

    public function messages(): array
    {
        return [
            'role_id.required'        => 'El rol es obligatorio.',
            'role_id.exists'          => 'El rol seleccionado no es válido.',
            'complex_id.required'     => 'El complejo es obligatorio.',
            'complex_id.exists'       => 'El complejo seleccionado no es válido.',
            'business_unit_id.exists' => 'La unidad de negocio seleccionada no es válida.',
            'concession_id.exists'    => 'La concesión seleccionada no es válida.',
            'phone.max'               => 'El teléfono no debe exceder 11 caracteres.',
        ];
    }
}
