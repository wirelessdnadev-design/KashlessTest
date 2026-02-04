<?php

namespace App\Livewire\NotificationCampaigns;

use App\Http\Requests\StoreNotificationCampaignRequest;
use Livewire\Component;
use App\Models\NotificationCampaign;
use App\Models\NotificationCampaignRecipient;
use App\Models\Group;
use App\Models\Tournament;
use App\Services\Notifications\RecipientBuilder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Componente Livewire para crear una nueva campaña de notificaciones.
 * Permite definir nombre, asunto, mensaje, base de destinatarios,
 * filtros aplicados, canales de envío y descripción.
 * @package App\Livewire\NotificationCampaigns
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-05
 */

class Create extends Component
{
    public $name;
    public $subject;
    public $message;
    public $recipient_base  = '';
    public $applied_filters = [];
    public $send_email      = false;
    public $send_sms        = false;
    public $send_whatsapp   = false;
    public $description;
    public $availableFilters = [];
    public $recipientCount = 0;

    public function mount()
    {
        $this->authorize('create', NotificationCampaign::class);
    }

    public function updatedRecipientBase($value)
    {
        $this->availableFilters = NotificationCampaign::availableFilters($value);
        $this->applied_filters  = [];
        $this->recipientCount   = 0;
    }

    public function updatedAppliedFilters($value, $key)
    {
        if (preg_match('/^(\d+)\.field$/', $key, $matches)) {
            $index = (int) $matches[1];
            $fieldName = $this->applied_filters[$index]['field'] ?? '';

            if ($fieldName) {
                $fieldConfig = collect($this->availableFilters)->firstWhere('field', $fieldName);

                if ($fieldConfig) {
                    $allowedOperators = $fieldConfig['operators'] ?? ['='];

                    $currentOperator = $this->applied_filters[$index]['operator'] ?? '';
                    if (!in_array($currentOperator, $allowedOperators)) {
                        $this->applied_filters[$index]['operator'] = $allowedOperators[0];
                    }

                    $fieldType = $fieldConfig['type'] ?? 'text';
                    if ($fieldType === 'boolean') {
                        $this->applied_filters[$index]['value'] = '1';
                    } elseif ($fieldType === 'number' || $fieldType === 'date') {
                        $this->applied_filters[$index]['value'] = '';
                    } else {
                        $this->applied_filters[$index]['value'] = '';
                    }
                }
            }
        }
    }

    public function addFilter()
    {
        $this->applied_filters[] = [
            'field'    => '',
            'operator' => '',
            'value'    => '',
        ];
    }

    public function removeFilter($index)
    {
        unset($this->applied_filters[$index]);
        $this->applied_filters = array_values($this->applied_filters);
        $this->calculateRecipients();
    }

    public function calculateRecipients()
    {
        if (!$this->recipient_base) {
            $this->recipientCount = 0;
            return;
        }

        try {
            $builder = new RecipientBuilder();
            $this->recipientCount = $builder->count($this->recipient_base, $this->applied_filters);
        } catch (\Throwable $e) {
            $this->recipientCount = 0;
            session()->flash('error', 'Error al calcular destinatarios: ' . $e->getMessage());
        }
    }

    public function rules()
    {
        $request = new StoreNotificationCampaignRequest();
        $request->merge($this->only([
            'send_email',    'send_sms',
            'send_whatsapp', 'message',
        ]));
        return $request->rules();
    }

    public function messages()
    {
        return (new StoreNotificationCampaignRequest())->messages();
    }

    public function save()
    {
        $this->validate();

        try {
            DB::transaction(function () {
                $campaign = NotificationCampaign::create([
                    ...$this->only([
                        'name',
                        'subject',
                        'message',
                        'recipient_base',
                        'applied_filters',
                        'send_email',
                        'send_sms',
                        'send_whatsapp',
                        'description',
                    ]),
                    'status'     => 'DRAFT',
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                $builder    = new RecipientBuilder();
                $recipients = $builder->build($this->recipient_base, $this->applied_filters);

                foreach ($recipients as $recipient) {
                    NotificationCampaignRecipient::create([
                        'campaign_id'    => $campaign->id,
                        'recipient_type' => $recipient['type'],
                        'recipient_id'   => $recipient['id'],
                        'email'          => $recipient['email'],
                        'phone'          => $recipient['phone'],
                        'name'           => $recipient['name'],
                        'metadata'       => $recipient['metadata'],
                        'status'         => 'PENDING',
                    ]);
                }

                $campaign->update([
                    'total_recipients' => $recipients->count(),
                ]);

                $campaign->audit('notification_campaigns.create', null, $campaign->toArray(), true);
                session()->flash('success', 'Campaña creada correctamente con ' . $recipients->count() . ' destinatarios!');
            });
        } catch (\Throwable $e) {
            if(isset($campaign))
                $campaign->audit('notification_campaigns.create', null, null, false, $e->getMessage());
            session()->flash('error', 'Ocurrió un error al crear la campaña: ' . $e->getMessage());
        }

        return redirect()->route('notification-campaigns.index');
    }

    public function render()
    {
        $recipientBases = NotificationCampaign::recipientBases();
        $operators      = NotificationCampaign::operators();

        $groups         = Group::where('is_active', true)->orderBy('name')->get();
        $tournaments    = Tournament::where('status', 'ACTIVO')->orderBy('name')->get();

        return view('livewire.notification-campaigns.create', [
            'recipientBases' => $recipientBases,
            'operators'      => $operators,
            'groups'         => $groups,
            'tournaments'    => $tournaments,
        ])->layout('layouts.app');
    }
}
