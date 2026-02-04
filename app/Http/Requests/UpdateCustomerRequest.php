<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name'        => ['required', 'string', 'max:100'],
            'email'            => ['required', 'email', 'max:255'],
            'phone'            => ['required', 'string', 'max:12'],
            'address'          => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required'        => 'El nombre completo es obligatorio.',
            'email.email'               => 'Debe ser un correo válido.',
            'email.required'            => 'El correo electrónico es obligatorio.',
            'email.max'                 => 'El correo electrónico no puede superar 255 caracteres.',
            'phone.required'            => 'El teléfono es obligatorio.',
            'phone.max'                 => 'El teléfono no puede superar 12 caracteres.',
            'address.required'          => 'La dirección es obligatoria.',
        ];
    }
}
