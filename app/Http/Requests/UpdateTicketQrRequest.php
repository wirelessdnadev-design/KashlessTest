<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTicketQrRequest extends FormRequest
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
            'name'              => 'required|string|max:255',
            'business_unit_id'  => 'nullable|exists:business_units,id|required_without:concession_id',
            'concession_id'     => 'nullable|exists:concessions,id|required_without:business_unit_id',
            'url'               => 'required|url|max:255',
            'is_active'         => 'required|boolean',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $hasBusiness   = $this->filled('business_unit_id');
            $hasConcession = $this->filled('concession_id');

            if ($hasBusiness && $hasConcession) {
                $validator->errors()->add('business_unit_id.required_without', 'No puede seleccionar ambas: Unidad de Negocio y Concesión.');
                $validator->errors()->add('concession_id.required_without', 'No puede seleccionar ambas: Concesión y Unidad de Negocio.');
            }

            if (! $hasBusiness && ! $hasConcession) {
                $validator->errors()->add('business_unit_id.required_without', 'Debe seleccionar la Unidad de Negocio o la Concesión.');
                $validator->errors()->add('concession_id.required_without', 'Debe seleccionar la Concesión o la Unidad de Negocio.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'name.required'                     => 'El nombre es obligatorio.',
            'name.string'                       => 'El nombre debe ser una cadena de texto.',
            'name.max'                          => 'El nombre no debe exceder los 255 caracteres.',
            'business_unit_id.exists'           => 'La unidad de negocio seleccionada no es válida.',
            'concession_id.exists'              => 'La concesión seleccionada no es válida.',
            'business_unit_id.required_without' => 'Selecciona la Unidad de Negocio si no seleccionas Concesión.',
            'concession_id.required_without'    => 'Selecciona la Concesión si no seleccionas Unidad de Negocio.',
            'url.required'                      => 'La URL es obligatoria.',
            'url.url'                           => 'La URL debe ser una URL válida.',
            'url.max'                           => 'La URL no debe exceder los 255 caracteres.',
        ];
    }
}
