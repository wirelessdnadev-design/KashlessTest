<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\ServiceCategory as ServiceCategoryModel;
use Illuminate\Validation\Rule;

/**
 * Form Request para validar la creación de una categoria servicio rol.
 *
 * Define las reglas de validación para los datos enviados al crear una categoria de servicio,
 * incluyendo nombre, estado y tipo unidad de negocio.
 *
 * Utilizada por el componente Livewire correspondiente.
 *
 * @package App\Http\Requests
 * @author Ian Labrada
 * @version 1.0.0
 */

/**
 * 10/28/2025
 * author Ian Labrada
 * version 1.0.1
 * se agrego la variable business_type_id para usarla en la regla unique del name
 * y asi validar que no existan dos categorias con el mismo nombre para un mismo tipo de negocio
 * y se elimino slug de messages
 */

class StoreServiceCategoryRequest extends FormRequest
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

    public ?string $business_type_id = null;
    public function rules(): array
    {
        $businessTypeId = $this->business_type_id;

        return [
            'name' => ['required', 'string', 'max:255',
                Rule::unique('service_categories', 'name')
                    ->where(fn($query) => $query->where('business_type_id', $businessTypeId)),
            ],
            'image'             => 'nullable|image|mimes:jpg,png|max:2048',
            'business_type_id'  => 'required|exists:business_types,id',
            'is_active'         => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique'               => 'Ya existe una categoría de servicio con ese nombre para el tipo de negocio seleccionado.',
            'name.required'             => 'El nombre es obligatorio.',
            'name.max'                  => 'El nombre no puede exceder 255 caracteres.',
            'image.image'               => 'El archivo debe ser una imagen.',
            'image.mimes'               => 'La imagen debe ser de tipo: jpg, jpeg, png, webp, gif, svg, bmp o tiff.',
            'image.max'                 => 'La imagen no puede superar 2MB.',
            'business_type_id.required' => 'El tipo de negocio es obligatorio.',
            'business_type_id.exists'   => 'El tipo de negocio seleccionado no existe.',
            'is_active.boolean'         => 'El campo de estado es inválido.',
        ];
    }
}
