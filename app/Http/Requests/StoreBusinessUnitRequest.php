<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBusinessUnitRequest extends FormRequest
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
            'name' => 'required|string|max:255|unique:business_units,name',
            'complex_id' => 'required|exists:complexes,id',
            'business_type_id' => 'nullable|exists:business_types,id',
            'store_number' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:11',
            'email' => 'nullable|email|max:255',
            'is_active' => 'required|boolean',
            'logo' => 'nullable|image|max:2048', // 2 MB
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre de la unidad es obligatorio.',
            'name.max' => 'El nombre de la unidad no puede exceder 255 caracteres.',
            'name.unique' => 'El nombre de la unidad ya está registrado.',
            'complex_id.required' => 'El complejo es obligatorio.',
            'complex_id.exists' => 'El complejo seleccionado no es válido.',
            'business_type_id.exists' => 'El tipo de negocio seleccionado no es válido.',
            'email.max' => 'El correo electrónico no puede exceder 255 caracteres.',
            'email.email' => 'El correo electrónico debe ser una dirección válida.',
            'phone.max' => 'El teléfono no puede exceder 11 caracteres.',
        ];
    }
}
