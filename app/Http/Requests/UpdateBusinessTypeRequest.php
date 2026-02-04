<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBusinessTypeRequest extends FormRequest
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
    public $businessTypeId;
    public function rules(): array
    {
        $id = $this->businessTypeId ?? $this->route('id');

        return [
            'name'        => 'required|string|max:255|unique:business_types,name,' . $id . ',id',
            'is_active'   => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'    => 'El nombre es obligatorio.',
            'name.unique'      => 'Ya existe un tipo de negocio con ese nombre.',
            'name.max'         => 'El nombre no puede exceder 255 caracteres.',
        ];
    }
}
