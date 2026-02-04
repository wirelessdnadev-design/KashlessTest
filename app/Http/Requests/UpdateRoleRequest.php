<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
/**
 * Form Request para validar la actualización de un rol existente.
 *
 * Define las reglas de validación para los datos enviados al actualizar un rol,
 * incluyendo nombre, estado y permisos seleccionados.
 * Permite la personalización del ID del rol para la regla unique.
 * La autorización puede ser personalizada según la lógica de usuario.
 *
 * Utilizada por el componente Livewire correspondiente y los controladores relacionados.
 *
 * @package App\Http\Requests
 * @author Ian Labrada
 * @version 1.0.0
 */

class UpdateRoleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }
    protected $roleId;

    public function setRoleId($roleId)
    {
        $this->roleId = $roleId;
        return $this;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:roles,name,' . $this->roleId . ',id',
            'is_active' => 'boolean',
            'selectedPermissions' => 'array|min:1',
            'selectedPermissions.*' => 'exists:permissions,id',
        ];
    }
}
