<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
/**
 * Form Request para validar la actualización de un categoria de producto existente.
 *
 * Define las reglas de validación para los datos enviados al actualizar una categoria de producto,
 * incluyendo nombre, estado y permisos seleccionados.
 * Permite la personalización del ID de la categoria para la regla unique.
 *
 * Utilizada por el componente Livewire correspondiente y los controladores relacionados.
 *
 * @package App\Http\Requests
 * @author Ian Labrada
 * @version 1.0.0
 */

class UpdateProductCategoryRequest extends FormRequest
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
    public $categoryId;
    public function rules(): array
    {
        $id = $this->categoryId ?? $this->route('category');

        return [
            'name'        => 'required|string|max:255|unique:product_categories,name,' . $id . ',id',
            'description' => 'nullable|string|max:255',
            'is_active'   => 'boolean',
            'image'       => 'nullable|image|mimes:jpg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'    => 'El nombre es obligatorio.',
            'name.unique'      => 'Ya existe una categoría con ese nombre.',
            'name.max'         => 'El nombre no puede exceder 255 caracteres.',
            'description.max'  => 'La descripción no puede exceder 255 caracteres.',
            'image.image'      => 'El archivo debe ser una imagen.',
            'image.max'        => 'La imagen no puede superar 2MB.',
        ];
    }
}
