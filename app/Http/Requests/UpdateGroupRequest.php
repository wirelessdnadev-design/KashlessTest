<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGroupRequest extends FormRequest
{
    public $groupId;
    public $category_id;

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
            'name'            => ['required', 'string', 'max:50',],
            'category_id'     => ['required', 'exists:sports_categories,id',],
            'coach_id'        => ['required', 'exists:users,id',],
            'max_capacity'    => ['required', 'integer', 'min:1',],
            'training_days'   => ['required', 'array', 'min:1',],
            'training_days.*' => ['string', 'in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado,Domingo',],
            'start_time'      => ['required', 'date_format:H:i',],
            'end_time'        => ['required', 'date_format:H:i', 'after:start_time',],
            'is_active'       => ['boolean',],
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
            'name.required'          => 'El nombre es obligatorio.',
            'name.string'            => 'El nombre debe ser texto.',
            'name.max'               => 'El nombre no puede exceder los 50 caracteres.',
            'category_id.required'   => 'La categoría deportiva es obligatoria.',
            'category_id.exists'     => 'La categoría deportiva seleccionada no es válida.',
            'coach_id.required'      => 'El entrenador es obligatorio.',
            'coach_id.exists'        => 'El entrenador seleccionado no es válido.',
            'max_capacity.required'  => 'La capacidad máxima es obligatoria.',
            'max_capacity.integer'   => 'La capacidad máxima debe ser un número entero.',
            'max_capacity.min'       => 'La capacidad máxima debe ser al menos 1.',
            'training_days.required' => 'Los días de entrenamiento son obligatorios.',
            'training_days.array'    => 'Los días de entrenamiento deben ser un arreglo.',
            'training_days.min'      => 'Debe seleccionar al menos un día de entrenamiento.',
            'training_days.*.string' => 'Cada día debe ser texto.',
            'training_days.*.in'     => 'El día seleccionado no es válido.',
            'start_time.required'    => 'La hora de inicio es obligatoria.',
            'start_time.date_format' => 'La hora de inicio debe tener el formato HH:MM.',
            'end_time.required'      => 'La hora de fin es obligatoria.',
            'end_time.date_format'   => 'La hora de fin debe tener el formato HH:MM.',
            'end_time.after'         => 'La hora de fin debe ser posterior a la hora de inicio.',
            'is_active.boolean'      => 'El estado debe ser verdadero o falso.',
        ];
    }
}
