<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNotificationTemplateRequest extends FormRequest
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
            'name'          => 'required|string|max:255',
            'event_type'    => 'required|string',
            'subject'       => 'nullable|string|max:255',
            'message'       => 'required|string',
            'send_sms'      => 'boolean',
            'send_whatsapp' => 'boolean',
            'send_email'    => [
                'boolean',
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
            'is_active'     => 'boolean',
            'description'   => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'         => 'El nombre es obligatorio.',
            'name.string'           => 'El nombre debe ser una cadena de texto.',
            'name.max'              => 'El nombre no debe exceder los 255 caracteres.',
            'event_type.required'   => 'El tipo de evento es obligatorio.',
            'event_type.string'     => 'El tipo de evento debe ser una cadena de texto.',
            'subject.string'        => 'El asunto debe ser una cadena de texto.',
            'subject.max'           => 'El asunto no debe exceder los 255 caracteres.',
            'message.required'      => 'El mensaje es obligatorio.',
            'message.string'        => 'El mensaje debe ser una cadena de texto.',
            'send_email.boolean'    => 'El campo enviar email debe ser verdadero o falso.',
            'send_sms.boolean'      => 'El campo enviar SMS debe ser verdadero o falso.',
            'send_whatsapp.boolean' => 'El campo enviar WhatsApp debe ser verdadero o falso.',
            'is_active.boolean'     => 'El campo activo debe ser verdadero o falso.',
            'description.string'    => 'La descripción debe ser una cadena de texto.',
            'description.max'       => 'La descripción no debe exceder los 1000 caracteres.',
        ];
    }

}
