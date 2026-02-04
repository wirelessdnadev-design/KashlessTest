<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Form Request para validar la actualización de un categoria de servicio existente.
 *
 * Define las reglas de validación para los datos enviados al actualizar una categoria de servicio,
 * incluyendo nombre, estado y permisos seleccionados.
 * Permite la personalización del ID de la categoria para la regla unique.
 *
 * Utilizada por el componente Livewire correspondiente y los controladores relacionados.
 *
 * @package App\Http\Requests
 * @author Ian Labrada
 * @version 1.0.0
 */

/**
 * 10/28/2025
 * author Ian Labrada
 * version 1.0.1
 * se elimino slug de messages
 */


class UpdateServiceCategoryRequest extends FormRequest
{
    public $business_type_id;
    public $serviceCategoryId;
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
        $businessTypeId = $this->business_type_id;
        $serviceCategoryId = $this->route('category') ?? $this->serviceCategoryId;


        return [
            'name' => ['required', 'string', 'max:100',
                Rule::unique('service_categories', 'name')
                    ->where(fn($query) => $query->where('business_type_id', $businessTypeId))
                    ->ignore($serviceCategoryId, 'id'),
            ],
            'business_type_id' => 'required|exists:business_types,id',
            'image'            => 'nullable|image|mimes:jpg,png|max:2048',
            'is_active'        => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'             => 'El nombre es obligatorio.',
            'name.unique'               => 'Ya existe una categoría de servicio con ese nombre para este tipo de negocio.',
            'name.max'                  => 'El nombre no puede exceder 100 caracteres.',
            'business_type_id.required' => 'El tipo de negocio es obligatorio.',
            'business_type_id.exists'   => 'El tipo de negocio seleccionado no existe.',
            'image.image'               => 'El archivo debe ser una imagen.',
            'image.max'                 => 'La imagen no puede superar 2MB.',
        ];
    }

}
