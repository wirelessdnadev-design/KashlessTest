<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Form Request para validar la actualización de un producto existente.
 *
 * Define las reglas de validación para los datos enviados al actualizar un producto,
 * incluyendo nombre, estado , entre otros.
 * Permite la personalización del ID de producto para la regla unique.
 *
 * Utilizada por el componente Livewire correspondiente.
 *
 * @package App\Http\Requests
 * @author Ian Labrada
 * @version 1.0.0
 */

class UpdateProductRequest extends FormRequest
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
        $productId = $this->productId ?? null;
        $concessionId = $this->concession_id ?? null;
        return [
            'name' => ['required', 'string', 'max:255',
                Rule::unique('products')
                    ->where(fn ($q) => $q->where('concession_id', $concessionId))
                    ->ignore($productId),
            ],
            'description' => ['nullable', 'string', 'max:255'],
            'sku' => ['nullable', 'string','min:3', 'max:36',
                Rule::unique('products')
                    ->where(fn ($q) => $q->where('concession_id', $concessionId))
                    ->ignore($productId),
            ],
            'upc' => ['required', 'string', 'min:8', 'max:12',
                Rule::unique('products')
                    ->where(fn ($q) => $q->where('concession_id', $concessionId))
                    ->ignore($productId),
            ],
            'cost' => ['required', 'numeric', 'min:1'],
            'sale_price' => ['required', 'numeric', 'min:1'],
            'category_id' => ['required', 'exists:product_categories,id'],
            'concession_id' => ['required', 'exists:concessions,id'],
            'is_active' => ['boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'         => 'El nombre es obligatorio.',
            'name.max'              => 'El nombre no puede tener más de 255 caracteres.',
            'name.unique'           => 'El nombre del producto ya está registrado en esta concesion.',
            'description.max'       => 'La descripción no puede tener más de 255 caracteres.',
            'sku.min'               => 'El SKU debe tener un minimo de 3 caracteres. ',
            'sku.max'               => 'El SKU no puede tener más de 36 caracteres.',
            'upc.max'               => 'El UPC no puede tener más de 12 caracteres.',
            'upc.min'               => 'El UPC debe tener un minimo de 8 caracteres.',
            'upc.required'          => 'El UPC es obligatorio.',
            'cost.required'         => 'El precio de compra es obligatorio.',
            'cost.numeric'          => 'El precio de compra debe ser un número.',
            'cost.min'              => 'El precio de compra debe ser mayor o igual a 1.',
            'sale_price.required'   => 'El precio de venta es obligatorio.',
            'sale_price.numeric'    => 'El precio de venta debe ser un número.',
            'sale_price.min'        => 'El precio de venta debe ser mayor o igual a 1.',
            'category_id.required'  => 'La categoría es obligatoria.',
            'category_id.exists'    => 'La categoría seleccionada no existe.',
            'concession_id.required'=> 'La concession es obligatoria.',
            'concession_id.exists'  => 'La concession seleccionada no existe.',
            'image.image'           => 'El archivo debe ser una imagen.',
            'image.max'             => 'La imagen no puede pesar más de 2MB.'
        ];
    }
}
