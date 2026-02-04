<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request para validar la creación de un nueva categoria producto.
 *
 * Define las reglas de validación para los datos enviados al crear una categoria de producto,
 * incluyendo nombre, estado, descripcion y imagen .
 *
 * Utilizada por el componente Livewire correspondiente.
 *
 * @package App\Http\Requests
 * @author Ian Labrada
 * @version 1.0.0
 */

class StoreProductCategoryRequest extends FormRequest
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
            'name'        => 'required|string|max:255|unique:product_categories,name',
            'description' => 'nullable|string|max:255',
            'is_active'   => 'boolean',
            'image'       => 'nullable|image|mimes:png,jpg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'El nombre es obligatorio.',
            'name.unique'        => 'Ya existe una categoría con ese nombre.',
            'name.max'           => 'El nombre no puede exceder 255 caracteres.',
            'description.max'    => 'La descripción no puede exceder 255 caracteres.',
            'image.image'        => 'El archivo debe ser una imagen.',
            'image.mimes'        => 'La imagen debe ser de tipo: png, jpg',
            'image.max'          => 'La imagen no puede superar 2MB.',
        ];
    }

}
