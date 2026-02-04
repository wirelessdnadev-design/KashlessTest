<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Clase UpdateServiceRequest
 * Maneja la validación de datos al actualizar un servicio.
 * Define las reglas de validación y los mensajes personalizados para la actualización.
 * @Author Ian Labrada
 * @Version 1.0.0
 */

class UpdateServiceRequest extends FormRequest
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
    public $serviceId;
    public function rules(): array
    {
        $id = $this->serviceId ?? $this->route('service');
        return [
            'name'        => 'required|string|max:255|unique:services,name,' . $id . ',id',
            'description' => 'nullable|string|max:255',
            'price'       => 'required|numeric|min:1',
            'is_active'   => 'boolean',
            'category_id' => 'required|exists:service_categories,id',
            'image'       => 'nullable|image|max:2048|mimes:png,jpg'
        ];
    }
    public function messages(): array
    {
        return [
            'name.required'        => 'El nombre es obligatorio.',
            'name.max'             => 'El nombre no puede tener más de 255 caracteres.',
            'name.unique'          => 'El nombre del servicio ya está registrado.',
            'description.max'      => 'La descripción no puede tener más de 255 caracteres.',
            'price.required'       => 'El precio es obligatorio.',
            'price.numeric'        => 'El precio debe ser un número.',
            'price.min'            => 'El precio debe ser mayor o igual a 1.',
            'category_id.required' => 'La categoría es obligatoria.',
            'category_id.exists'   => 'La categoría seleccionada no existe.',
            'image.image'          => 'El archivo debe ser una imagen.',
            'image.max'            => 'La imagen no puede pesar más de 2MB.'
        ];
    }
}
