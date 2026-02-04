<?php

namespace App\Livewire\NotificationCampaigns;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\NotificationCampaign;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Jobs\SendCampaignNotificationJob;

/**
 * Componente Livewire para listar y gestionar campañas de notificaciones.
 * Permite buscar, filtrar, eliminar y enviar campañas.
 * @package App\Livewire\NotificationCampaigns
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-05
 */

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $filter_status = '';
    public $filter_recipient_base = '';

    public $confirmingDelete = false;
    public $campaignToDelete;

    public $confirmingSend = false;
    public $campaignToSend = null;

    protected $queryString = ['search', 'filter_status', 'filter_recipient_base'];

    public function mount()
    {
        $this->authorize('view', NotificationCampaign::class);
    }

    public function updatingSearch() { $this->resetPage(); }
    public function updatingFilterStatus() { $this->resetPage(); }
    public function updatingFilterRecipientBase() { $this->resetPage(); }

    public function confirmDelete($campaignId)
    {
        $campaign = NotificationCampaign::findOrFail($campaignId);

        $this->campaignToDelete = $campaign;
        $this->confirmingDelete = true;
    }

    public function delete()
    {
        if (!$this->campaignToDelete)
            return;

        try {
            DB::transaction(function () {
                $campaign = $this->campaignToDelete;

                if ($campaign->status === 'SENDING' || $campaign->status === 'SENT') {
                    session()->flash('error', 'No se puede eliminar una campaña que está enviándose o ya fue enviada.');
                    $this->confirmingDelete = false;
                    $this->campaignToDelete = null;
                    return;
                }

                $before = $campaign->toArray();
                $campaign->delete();
                $campaign->audit('notification_campaigns.delete', $before, null, true);

                session()->flash('success', 'Campaña eliminada correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($this->campaignToDelete))
                $this->campaignToDelete->audit('notification_campaigns.delete', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al eliminar la campaña.');
        }

        $this->confirmingDelete = false;
        $this->campaignToDelete = null;
    }

    public function confirmSend($campaignId)
    {
        $this->campaignToSend = NotificationCampaign::findOrFail($campaignId);
        $this->authorize('update', $this->campaignToSend);

        if ($this->campaignToSend->status !== 'DRAFT') {
            session()->flash('error', 'Esta campaña ya fue enviada o está en proceso.');
            return;
        }

        if ($this->campaignToSend->total_recipients === 0) {
            session()->flash('error', 'Esta campaña no tiene destinatarios.');
            return;
        }

        $this->confirmingSend = true;
    }

    public function sendCampaign()
    {
        if (!$this->campaignToSend) {
            return;
        }

        $this->authorize('update', $this->campaignToSend);

        if ($this->campaignToSend->status !== 'DRAFT') {
            session()->flash('error', 'Esta campaña ya fue enviada o está en proceso.');
            $this->confirmingSend = false;
            $this->campaignToSend = null;
            return;
        }

        try {
            $this->campaignToSend->update([
                'status' => 'PENDING',
                'sent_at' => now(),
                'updated_by' => Auth::id(),
            ]);

            SendCampaignNotificationJob::dispatch($this->campaignToSend->id);

            $this->campaignToSend->audit(
                'notification_campaigns.send',
                ['status' => 'DRAFT'],
                ['status' => 'PENDING'],
                true
            );

            session()->flash('success',
                "Campaña '{$this->campaignToSend->name}' enviándose a " .
                number_format($this->campaignToSend->total_recipients) .
                " destinatarios. El proceso se completará en segundo plano."
            );

        } catch (\Throwable $e) {
            if ($this->campaignToSend)
                $this->campaignToSend->audit('notification_campaigns.send', null, null, false, $e->getMessage());
            session()->flash('error', 'Error al enviar la campaña: ' . $e->getMessage());
        }

        $this->confirmingSend = false;
        $this->campaignToSend = null;
    }

    public function render()
    {
        $campaigns = NotificationCampaign::with(['creator', 'updater'])
            ->when($this->search, fn($q) =>
            $q->where('name', 'like', "%{$this->search}%")
            )
            ->when($this->filter_status, fn($q) =>
            $q->where('status', $this->filter_status)
            )
            ->when($this->filter_recipient_base, fn($q) =>
            $q->where('recipient_base', $this->filter_recipient_base)
            )
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $recipientBases = NotificationCampaign::recipientBases();

        return view('livewire.notification-campaigns.index', [
            'campaigns' => $campaigns,
            'recipientBases' => $recipientBases,
        ])->layout('layouts.app');
    }
}
