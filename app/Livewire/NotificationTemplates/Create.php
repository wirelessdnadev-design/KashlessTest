<?php

namespace App\Livewire\NotificationTemplates;

use App\Http\Requests\StoreNotificationTemplateRequest;
use Livewire\Component;
use App\Models\NotificationTemplate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para crear una nueva plantilla de notificación.
 * Permite definir nombre, tipo de evento, asunto, mensaje, canales de envío y estado.
 * @package App\Livewire\NotificationTemplates
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2025-12-30
 */

class Create extends Component
{
    public $name;
    public $event_type;
    public $subject;
    public $message;
    public $send_email = false;
    public $send_sms = false;
    public $send_whatsapp = false;
    public $is_active = true;
    public $description;
    public $available_variables = [];

    public function mount()
    {
        $this->authorize('create', NotificationTemplate::class);
    }

    public function updatedEventType($value)
    {
        $events = NotificationTemplate::availableEvents();
        if (isset($events[$value])) {
            $this->available_variables = $events[$value]['variables'];
        }
    }

    public function insertVariable($variable)
    {
        $this->message .= '{' . $variable . '}';
    }

    public function rules()
    {
        $request = new StoreNotificationTemplateRequest();
        $request->merge($this->only([
            'name', 'event_type', 'subject', 'message',
            'send_email', 'send_sms', 'send_whatsapp',
            'is_active', 'description'
        ]));
        return $request->rules();
    }

    public function messages()
    {
        return (new StoreNotificationTemplateRequest())->messages();
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $template = NotificationTemplate::create([
                    'name' => $this->name,
                    'event_type' => $this->event_type,
                    'subject' => $this->subject,
                    'message' => $this->message,
                    'send_email' => $this->send_email,
                    'send_sms' => $this->send_sms,
                    'send_whatsapp' => $this->send_whatsapp,
                    'is_active' => $this->is_active,
                    'description' => $this->description,
                    'available_variables' => $this->available_variables,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                $template->audit('notification_templates.create', null, $template->toArray(), true);
                session()->flash('success', 'Plantilla de notificación creada correctamente!');
            });
        } catch (\Throwable $e) {
            if(isset($template))
                $template->audit('notification_templates.create', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al crear la plantilla.');
        }

        return redirect()->route('notification-templates.index');
    }

    public function render()
    {
        $events = NotificationTemplate::availableEvents();

        return view('livewire.notification-templates.create', [
            'events' => $events,
        ])->layout('layouts.app');
    }
}
