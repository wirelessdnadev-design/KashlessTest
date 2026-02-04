<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNotificationCampaignRequest extends FormRequest
{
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
            'name'                       => 'required|string|max:255',
            'subject'                    => 'nullable|string|max:255',
            'message'                    => ['required', 'string',
                function ($attribute, $value, $fail) {
                    $textOnly = strip_tags($value);
                    $textOnly = trim($textOnly);

                    if (empty($textOnly)) {
                        $fail('El mensaje es obligatorio.');
                    }

                    if (strlen($textOnly) < 5) {
                        $fail('El mensaje debe tener al menos 5 caracteres.');
                    }
                },
            ],
            'recipient_base'             => 'required|string|in:customers,kids_parents,teams',
            'applied_filters'            => 'nullable|array',
            'applied_filters.*.field'    => 'required|string',
            'applied_filters.*.operator' => 'required|string',
            'applied_filters.*.value'    => 'nullable',
            'send_email'                 => [ 'boolean',
                function ($attribute, $value, $fail) {
                    if (
                        !$this->send_email &&
                        !$this->send_sms &&
                        !$this->send_whatsapp
                    ) {
                        $fail('Debe seleccionar al menos un canal de envío (Email, SMS o WhatsApp).');
                    }
                },
            ],
            'send_sms'                  => 'boolean',
            'send_whatsapp'             => 'boolean',
            'description'               => 'nullable|string|max:1000',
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
            'name.required'                       => 'El nombre de la campaña es obligatorio.',
            'name.max'                            => 'El nombre no puede exceder 255 caracteres.',
            'subject.max'                         => 'El asunto no puede exceder 255 caracteres.',
            'message.required'                    => 'El mensaje es obligatorio.',
            'recipient_base.required'             => 'Debe seleccionar una base de destinatarios.',
            'recipient_base.in'                   => 'La base de destinatarios seleccionada no es válida.',
            'applied_filters.array'               => 'Los filtros deben ser un array.',
            'applied_filters.*.field.required'    => 'El campo del filtro es obligatorio.',
            'applied_filters.*.operator.required' => 'El operador del filtro es obligatorio.',
            'send_email.boolean'                  => 'El valor de envío por email debe ser verdadero o falso.',
            'send_sms.boolean'                    => 'El valor de envío por SMS debe ser verdadero o falso.',
            'send_whatsapp.boolean'               => 'El valor de envío por WhatsApp debe ser verdadero o falso.',
            'description.max'                     => 'La descripción no puede exceder 1000 caracteres.',
        ];
    }
}
