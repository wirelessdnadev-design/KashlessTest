<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/**
 * Form Request para validar la creación de un nuevo usuario.
 *
 * Define las reglas de validación para los datos enviados al registrar un usuario,
 * incluyendo nombre, correo electrónico y contraseña.
 * Utiliza reglas de seguridad para la contraseña y verifica la unicidad del correo.
 * Personaliza los mensajes de error para una mejor experiencia de usuario.
 *
 * Utilizada por controladores y componentes Livewire relacionados al registro de usuarios.
 *
 * @package App\Http\Requests
 * @author Ian Labrada
 * @version 1.0.0
 */
class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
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
            'password.required' => 'La contraseña es obligatoria.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ];
    }
}
