<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\StudentInscription;

class StoreStudentInscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kid_id' => ['required', 'exists:kids,id',
                function ($attribute, $value, $fail) {
                    $exists = StudentInscription::where('kid_id', $value)->exists();
                    if ($exists)
                        $fail('Este alumno ya tiene una inscripción registrada.');
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'kid_id.required' => 'El alumno es obligatorio.',
            'kid_id.exists'   => 'El alumno seleccionado no es válido.',
        ];
    }
}
