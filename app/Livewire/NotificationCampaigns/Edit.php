<?php

namespace App\Livewire\NotificationCampaigns;

use Livewire\Component;
use App\Models\NotificationCampaign;
use App\Models\Group;
use App\Models\Tournament;
use App\Http\Requests\UpdateNotificationCampaignRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para editar una campaña de notificaciones existente.
 * Permite modificar nombre, asunto, mensaje, canales de envío y descripción.
 * @package App\Livewire\NotificationCampaigns
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-05
 */

class Edit extends Component
{
    public $campaignId;
    public $name;
    public $subject;
    public $message;
    public $recipient_base;
    public $applied_filters = [];
    public $send_email;
    public $send_sms;
    public $send_whatsapp;
    public $description;
    public $status;

    public $availableFilters = [];

    public function mount($campaign)
    {
        $campaignModel = NotificationCampaign::findOrFail($campaign);
        $this->authorize('update', $campaignModel);

        $this->campaignId       = $campaignModel->id;
        $this->name             = $campaignModel->name;
        $this->subject          = $campaignModel->subject;
        $this->message          = $campaignModel->message;
        $this->recipient_base   = $campaignModel->recipient_base;
        $this->applied_filters  = $campaignModel->applied_filters ?? [];
        $this->send_email       = $campaignModel->send_email;
        $this->send_sms         = $campaignModel->send_sms;
        $this->send_whatsapp    = $campaignModel->send_whatsapp;
        $this->description      = $campaignModel->description;
        $this->status           = $campaignModel->status;

        $this->availableFilters = NotificationCampaign::availableFilters($this->recipient_base);
    }

    public function rules()
    {
        $request = new UpdateNotificationCampaignRequest();
        $request->merge($this->only([
            'send_email',    'send_sms',
            'send_whatsapp', 'message',
        ]));
        return $request->rules();
    }

    public function messages()
    {
        return (new UpdateNotificationCampaignRequest())->messages();
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $campaign = NotificationCampaign::findOrFail($this->campaignId);

                if ($campaign->status !== 'DRAFT') {
                    session()->flash('error', 'Solo se pueden editar campañas en borrador.');
                    return;
                }

                $before = $campaign->toArray();

                $campaign->update([
                    ...$this->only([
                        'name',
                        'subject',
                        'message',
                        'send_email',
                        'send_sms',
                        'send_whatsapp',
                        'description',
                    ]),
                    'updated_by' => Auth::id(),
                ]);

                $after = $campaign->fresh()->toArray();
                $campaign->audit('notification_campaigns.update', $before, $after, true);
                session()->flash('success', 'Campaña actualizada correctamente!');
            });
        } catch (\Throwable $e) {
            if(isset($campaign))
                $campaign->audit('notification_campaigns.update', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al actualizar la campaña.');
        }

        return redirect()->route('notification-campaigns.index');
    }

    public function render()
    {
        $recipientBases = NotificationCampaign::recipientBases();
        $operators      = NotificationCampaign::operators();

        $groups         = Group::where('is_active', true)->orderBy('name')->get();
        $tournaments    = Tournament::where('status', 'ACTIVO')->orderBy('name')->get();

        return view('livewire.notification-campaigns.edit', [
            'recipientBases' => $recipientBases,
            'operators'      => $operators,
            'groups'         => $groups,
            'tournaments'    => $tournaments,
        ])->layout('layouts.app');
    }
}
