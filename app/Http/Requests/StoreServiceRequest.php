<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Clase StoreServiceRequest
 * Maneja la validación de datos al crear un nuevo servicio.
 * Define las reglas de validación y los mensajes personalizados para la creación.
 * @author Ian Labrada
 * @version 1.0.0
 */

class StoreServiceRequest extends FormRequest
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
            'name'        => 'required|string|max:255|unique:services,name',
            'description' => 'nullable|string|max:255',
            'price'       => 'required|numeric|min:1',
            'is_active'   => 'boolean',
            'category_id' => 'required|exists:service_categories,id',
            'image'       => 'nullable|image|mimes:png,jpg|max:2048'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => 'El nombre es obligatorio.',
            'name.max'             => 'El nombre no puede tener más de 255 caracteres.',
            'name.unique'          => 'El nombre del servicio ya esta registrado.',
            'description.max'      => 'La descripción no puede tener más de 255 caracteres.',
            'price.required'       => 'El precio es obligatorio.',
            'price.numeric'        => 'El precio debe ser un número.',
            'price.min'            => 'El precio debe ser mayor o igual a 1.',
            'category_id.required' => 'La categoría es obligatoria.',
            'category_id.exists'   => 'La categoría seleccionada no es válida.',
            'image.image'          => 'El archivo debe ser una imagen.',
            'image.mimes'          => 'La imagen debe ser de tipo: png, jpg',
            'image.max'            => 'La imagen no puede superar 2MB.',
        ];
    }
}
