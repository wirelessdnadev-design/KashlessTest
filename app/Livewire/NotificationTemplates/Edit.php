<?php

namespace App\Livewire\NotificationTemplates;

use App\Http\Requests\UpdateNotificationTemplateRequest;
use Livewire\Component;
use App\Models\NotificationTemplate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para editar una plantilla de notificación existente.
 * Permite actualizar nombre, tipo de evento, asunto, mensaje, canales de envío y estado.
 * @package App\Livewire\NotificationTemplates
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2025-12-30
 */

class Edit extends Component
{
    public $templateId;
    public $name;
    public $event_type;
    public $subject;
    public $message;
    public $send_email;
    public $send_sms;
    public $send_whatsapp;
    public $is_active;
    public $description;
    public $available_variables = [];
    public $originally_active;

    public function mount($template)
    {
        $templateModel = NotificationTemplate::findOrFail($template);
        $this->authorize('update', $templateModel);

        $this->templateId          = $templateModel->id;
        $this->name                = $templateModel->name;
        $this->event_type          = $templateModel->event_type;
        $this->subject             = $templateModel->subject;
        $this->message             = $templateModel->message;
        $this->send_email          = $templateModel->send_email;
        $this->send_sms            = $templateModel->send_sms;
        $this->send_whatsapp       = $templateModel->send_whatsapp;
        $this->is_active           = $templateModel->is_active;
        $this->description         = $templateModel->description;
        $this->available_variables = $templateModel->available_variables ?? [];
        $this->originally_active   = $this->is_active;
    }
    public function toggleActive()
    {
        if (!$this->originally_active)
            $this->is_active = !$this->is_active;
    }

    public function updatedEventType($value)
    {
        $events = NotificationTemplate::availableEvents();
        if (isset($events[$value]))
            $this->available_variables = $events[$value]['variables'];
    }

    public function insertVariable($variable)
    {
        $this->message .= '{' . $variable . '}';
    }

    public function rules()
    {
        $request = new UpdateNotificationTemplateRequest();
        $request->merge($this->only([
            'name', 'event_type', 'subject', 'message',
            'send_email', 'send_sms', 'send_whatsapp',
            'is_active', 'description'
        ]));
        return $request->rules();
    }

    public function messages()
    {
        return (new UpdateNotificationTemplateRequest())->messages();
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $template = NotificationTemplate::findOrFail($this->templateId);
                $before   = $template->toArray();

                $template->update(
                    $this->only([
                        'name',
                        'event_type',
                        'subject',
                        'message',
                        'send_email',
                        'send_sms',
                        'send_whatsapp',
                        'is_active',
                        'description',
                        'available_variables',
                    ]) + [
                        'updated_by' => Auth::id(),
                    ]
                );

                $after = $template->fresh()->toArray();
                $template->audit('notification_templates.update', $before, $after, true);
                session()->flash('success', 'Plantilla actualizada correctamente!');
            });
        } catch (\Throwable $e) {
            if(isset($template))
                $template->audit('notification_templates.update', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al actualizar la plantilla.');
        }

        return redirect()->route('notification-templates.index');
    }

    public function render()
    {
        $events = NotificationTemplate::availableEvents();

        return view('livewire.notification-templates.edit', [
            'events' => $events,
        ])->layout('layouts.app');
    }
}
