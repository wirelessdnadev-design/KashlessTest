<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTeamsRequest extends FormRequest
{
    protected $teamId;

    public function __construct($teamId = null)
    {
        parent::__construct();
        $this->teamId = $teamId;
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('teams', 'name')->ignore($this->teamId)
            ],
            'representative_id' => 'required|exists:customers,id',
            'sub_representative_id' => 'nullable|exists:customers,id|different:representative_id',
            'business_unit_id' => 'required|exists:business_units,id',
            'is_active' => 'required|boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del equipo es obligatorio.',
            'name.max' => 'El nombre no puede exceder 255 caracteres.',
            'name.unique' => 'Ya existe un equipo con este nombre.',
            'representative_id.required' => 'Debe seleccionar un representante.',
            'representative_id.exists' => 'El representante seleccionado no existe.',
            'sub_representative_id.exists' => 'El sub-representante seleccionado no existe.',
            'sub_representative_id.different' => 'El sub-representante debe ser diferente al representante.',
            'business_unit_id.required' => 'Debe seleccionar una unidad de negocio.',
            'business_unit_id.exists' => 'La unidad de negocio seleccionada no existe.',
            'is_active.required' => 'El estado es obligatorio.',
            'is_active.boolean' => 'El estado debe ser verdadero o falso.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nombre del equipo',
            'representative_id' => 'representante',
            'sub_representative_id' => 'sub-representante',
            'business_unit_id' => 'unidad de negocio',
            'is_active' => 'estado',
        ];
    }
}
