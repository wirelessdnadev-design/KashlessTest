<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBusinessUnitRequest extends FormRequest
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

    public $businessUnit;
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('business_units', 'name')->ignore($this->businessUnit),
            ],
            'business_type_id' => 'nullable|exists:business_types,id',
            'store_number' => 'nullable|string|max:10',
            'is_active' => 'required|boolean',
            'phone' => 'nullable|string|max:11',
            'email' => 'nullable|email|max:255',
            'complex_id' => 'required|exists:complexes,id',
            'logo' => 'nullable|image|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.unique' => 'El nombre ya está registrado.',
            'name.max' => 'El nombre no puede exceder 255 caracteres.',
            'phone.max' => 'El teléfono no puede exceder 11 caracteres.',
            'phone.numeric' => 'El teléfono debe contener solo números.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El correo debe ser una dirección válida.',
            'email.unique' => 'Este correo ya está registrado.',
            'logo.image' => 'El archivo debe ser una imagen.',
            'logo.max' => 'La imagen no debe superar los 2MB.',
        ];
    }
}
