<?php

namespace App\Livewire\NotificationCampaigns;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\NotificationCampaign;
use App\Models\NotificationCampaignRecipient;
use App\Jobs\SendCampaignNotificationJob;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para mostrar los detalles de una campaña de notificaciones.
 * Permite ver información de la campaña, destinatarios y enviar la campaña.
 * @package App\Livewire\NotificationCampaigns
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-05
 */

class Show extends Component
{
    use WithPagination;

    public $campaignId;
    public $campaign;

    public $confirmingSend = false;

    public function mount($campaign)
    {
        $this->campaign = NotificationCampaign::with(['creator', 'updater'])->findOrFail($campaign);
        $this->campaignId = $this->campaign->id;

        $this->authorize('view', $this->campaign);
    }

    public function confirmSend()
    {
        $this->authorize('update', $this->campaign);

        if ($this->campaign->status !== 'DRAFT') {
            session()->flash('error', 'Solo se pueden enviar campañas en estado BORRADOR.');
            return;
        }
        if ($this->campaign->total_recipients === 0) {
            session()->flash('error', 'No hay destinatarios para enviar.');
            return;
        }
        $this->confirmingSend = true;
    }

    public function send()
    {
        if (!$this->confirmingSend || $this->campaign->status !== 'DRAFT')
            return;

        try {
            DB::transaction(function () {
                $this->campaign->update([
                    'status' => 'SENDING',
                    'sent_at' => now(),
                ]);

                SendCampaignNotificationJob::dispatch($this->campaign->id);

                session()->flash('success', 'Campaña en proceso de envío!');
            });
        } catch (\Throwable $e) {
            session()->flash('error', 'Error al enviar campaña: ' . $e->getMessage());
        }

        $this->confirmingSend = false;

        $this->campaign = NotificationCampaign::findOrFail($this->campaignId);
    }

    public function render()
    {
        $recipients = NotificationCampaignRecipient::where('campaign_id', $this->campaignId)
            ->orderBy('status', 'asc')
            ->orderBy('name', 'asc')
            ->paginate(50);

        return view('livewire.notification-campaigns.show', [
            'recipients' => $recipients,
        ])->layout('layouts.app');
    }
}
