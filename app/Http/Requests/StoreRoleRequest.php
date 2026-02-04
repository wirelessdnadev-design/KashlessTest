<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
/**
 * Form Request para validar la creación de un nuevo rol.
 *
 * Define las reglas de validación para los datos enviados al crear un rol,
 * incluyendo nombre, estado y permisos seleccionados.
 * La autorización puede ser personalizada según la lógica de usuario.
 *
 * Utilizada por el componente Livewire correspondiente.
 *
 * @package App\Http\Requests
 * @author Ian Labrada
 * @version 1.0.0
 */

class StoreRoleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:roles,name,' . $this->route('role'),
            'is_active' => 'boolean',
            'selectedPermissions' => 'array|min:1',
            'selectedPermissions.*' => 'exists:permissions,id',
        ];
    }
}
