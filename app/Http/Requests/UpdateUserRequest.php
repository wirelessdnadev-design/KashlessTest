<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
/**
 * Form Request para validar la actualización de un usuario.
 *
 * Define las reglas de validación para los datos enviados al actualizar un usuario,
 * incluyendo nombre, correo electrónico y contraseña.
 * Permite la personalización del ID del usuario para la regla unique del email.
 * Personaliza los mensajes de error para una mejor experiencia de usuario.
 *
 * Utilizada por controladores y componentes Livewire relacionados a la edición de usuarios.
 *
 * @package App\Http\Requests
 * @author Ian Labrada
 * @version 1.0.0
 */

class UpdateUserRequest extends FormRequest
{
    protected $userId;

    public function setUserId($userId)
    {
        $this->userId = $userId;
        return $this;
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->userId ?? $this->route('user');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $id . ',id'],
            'password' => ['nullable', 'string', 'confirmed', Password::min(8)], // nullable porque no siempre se actualiza
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.max' => 'El nombre no puede exceder 255 caracteres.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El correo debe ser una dirección válida.',
            'email.unique' => 'Este correo ya está registrado.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ];
    }

}
