<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKidRequest extends FormRequest
{
    protected $type = null;
    protected $currentStep = null;

    public function authorize(): bool
    {
        return true;
    }

    public function setType(?string $type): void
    {
        $this->type = $type;
    }

    public function setStep(?int $step): void
    {
        $this->currentStep = $step;
    }

    public function rules(): array
    {
        $isAlumno = $this->type === 'ALUMNO' || $this->input('type') === 'ALUMNO';

        $allRules = [
            'customer_id'              => ['required', 'exists:customers,id'],
            'full_name'                => ['required', 'string', 'max:100'],
            'birth_place'              => ['required', 'string', 'max:150'],
            'birth_date'               => ['required', 'date', 'before:today'],
            'age'                      => ['required', 'integer', 'min:0', 'max:120'],
            'gender'                   => ['required', 'in:F,M'],
            'group'                    => ['nullable', 'exists:groups,id'],
            'business_unit_id'         => ['required', 'exists:business_units,id'],
            'relationship'             => ['required', 'in:MADRE,PADRE,MAESTRO'],
            'emergency_phone'          => ['required', 'string', 'max:12'],
            'type'                     => ['required', 'in:ALUMNO,JUGADOR'],
            'is_active'                => ['boolean'],
            'bone_injury'              => ['boolean'],
            'bone_injury_detail'       => ['nullable', 'string', 'max:255'],
            'muscle_injury'            => ['boolean'],
            'muscle_injury_detail'     => ['nullable', 'string', 'max:255'],
            'has_allergy'              => ['boolean'],
            'allergy_detail'           => ['nullable', 'string', 'max:255'],
            'blood_type'               => [$isAlumno ? 'required' : 'nullable', 'string', 'max:5'],
            'height_cm'                => [$isAlumno ? 'required' : 'nullable', 'integer', 'min:1', 'max:300'],
            'weight_kg'                => [$isAlumno ? 'required' : 'nullable', 'numeric', 'min:0.1', 'max:500'],
            'birth_certificate_file'   => [$isAlumno ? 'required' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'curp_or_school_id_file'   => [$isAlumno ? 'required' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'photos_file'              => [$isAlumno ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
            'medical_certificate_file' => [$isAlumno ? 'required' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];

        if ($this->currentStep) {
            return $this->getRulesForStep($this->currentStep, $allRules);
        }

        return $allRules;
    }

    protected function getRulesForStep(int $step, array $allRules): array
    {
        $stepRules = [
            1 => ['full_name', 'birth_place', 'birth_date', 'age', 'gender', 'type',],
            2 => ['customer_id','relationship','emergency_phone','business_unit_id','group','is_active',],
            3 => ['bone_injury', 'bone_injury_detail', 'muscle_injury', 'muscle_injury_detail', 'has_allergy',
                  'allergy_detail', 'blood_type', 'height_cm', 'weight_kg',],
            4 => ['birth_certificate_file', 'curp_or_school_id_file', 'photos_file', 'medical_certificate_file',],
        ];

        $fieldsForStep = $stepRules[$step] ?? [];

        return array_filter($allRules, function ($key) use ($fieldsForStep) {
            return in_array($key, $fieldsForStep);
        }, ARRAY_FILTER_USE_KEY);
    }

    public function messages(): array
    {
        return [
            'customer_id.required'              => 'El cliente es obligatorio.',
            'customer_id.exists'                => 'El cliente seleccionado no existe.',
            'full_name.required'                => 'El nombre completo es obligatorio.',
            'full_name.max'                     => 'El nombre no puede exceder 100 caracteres.',
            'birth_place.required'              => 'El lugar de nacimiento es obligatorio.',
            'birth_place.max'                   => 'El lugar de nacimiento no puede exceder 150 caracteres.',
            'birth_date.required'               => 'La fecha de nacimiento es obligatoria.',
            'birth_date.date'                   => 'La fecha de nacimiento debe ser una fecha válida.',
            'birth_date.before'                 => 'La fecha de nacimiento debe ser anterior a hoy.',
            'age.required'                      => 'La edad es obligatoria.',
            'age.integer'                       => 'La edad debe ser un número entero.',
            'gender.required'                   => 'El género es obligatorio.',
            'gender.in'                         => 'El género debe ser Femenino o Masculino.',
            'group.exists'                      => 'El grupo seleccionado no existe.',
            'business_unit_id.required'         => 'La unidad de negocio es obligatoria.',
            'business_unit_id.exists'           => 'La unidad de negocio seleccionada no existe.',
            'relationship.required'             => 'La relación es obligatoria.',
            'relationship.in'                   => 'La relación debe ser MADRE, PADRE o MAESTRO.',
            'emergency_phone.required'          => 'El teléfono de emergencia es obligatorio.',
            'emergency_phone.max'               => 'El teléfono no puede exceder 12 caracteres.',
            'type.required'                     => 'El tipo es obligatorio.',
            'type.in'                           => 'El tipo debe ser ALUMNO o JUGADOR.',
            'blood_type.required'               => 'El tipo de sangre es obligatorio para alumnos.',
            'height_cm.required'                => 'La altura es obligatoria para alumnos.',
            'height_cm.integer'                 => 'La altura debe ser un número entero.',
            'height_cm.min'                     => 'La altura debe ser mayor a 0.',
            'height_cm.max'                     => 'La altura no puede exceder 300 cm.',
            'weight_kg.required'                => 'El peso es obligatorio para alumnos.',
            'weight_kg.numeric'                 => 'El peso debe ser un número.',
            'weight_kg.min'                     => 'El peso debe ser mayor a 0.',
            'weight_kg.max'                     => 'El peso no puede exceder 500 kg.',
            'birth_certificate_file.required'   => 'El acta de nacimiento es obligatoria para alumnos.',
            'birth_certificate_file.mimes'      => 'El acta de nacimiento debe ser PDF o imagen.',
            'birth_certificate_file.max'        => 'El acta de nacimiento no puede exceder 5MB.',
            'curp_or_school_id_file.required'   => 'El CURP o credencial escolar es obligatorio para alumnos.',
            'curp_or_school_id_file.mimes'      => 'El CURP o credencial debe ser PDF o imagen.',
            'curp_or_school_id_file.max'        => 'El CURP o credencial no puede exceder 5MB.',
            'photos_file.required'              => 'Las fotografías son obligatorias para alumnos.',
            'photos_file.mimes'                 => 'Las fotografías deben ser imágenes.',
            'photos_file.max'                   => 'Las fotografías no pueden exceder 5MB.',
            'medical_certificate_file.required' => 'El certificado médico es obligatorio para alumnos.',
            'medical_certificate_file.mimes'    => 'El certificado médico debe ser PDF o imagen.',
            'medical_certificate_file.max'      => 'El certificado médico no puede exceder 5MB.',
        ];
    }
}

