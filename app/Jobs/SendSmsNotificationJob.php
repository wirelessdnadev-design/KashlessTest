<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\NotificationCampaign;
use App\Models\NotificationCampaignRecipient;
use App\Services\Notifications\Notifier;
use App\Jobs\Traits\UpdatesRecipientStatus;
use Illuminate\Support\Facades\Log;

/**
 * Job para enviar notificaciones por sms
 * Utilizando el servicio Notifier y el trait UpdatesRecipientStatus
 * @package App\Jobs
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2026-01-07
 */

class SendSmsNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    use UpdatesRecipientStatus;

    public $tries = 3;
    public $timeout = 60;

    public function __construct(
        public string $recipientId,
        public string $campaignId
    )
    {
    }

    public function handle(Notifier $notifier): void
    {
        $recipient = NotificationCampaignRecipient::find($this->recipientId);
        $campaign = NotificationCampaign::find($this->campaignId);

        if (!$recipient || !$campaign) {
            return;
        }

        try {
            if ($recipient->phone) {
                $smsSent = $notifier->sms(
                    $recipient->phone,
                    $campaign->message
                );

                if ($smsSent) {
                    $recipient->update([
                        'sms_status' => 'SENT',
                        'sms_sent_at' => now(),
                        'sms_error' => null,
                    ]);
                } else {
                    $recipient->update([
                        'sms_status' => 'FAILED',
                        'sms_error' => 'Error al enviar SMS',
                    ]);
                }
            } else {
                $recipient->update([
                    'sms_status' => 'SKIPPED',
                    'sms_error' => 'Sin número de teléfono',
                ]);
            }

            $this->updateRecipientStatus($this->recipientId, $this->campaignId);

        } catch (\Throwable $e) {
            Log::error('SMS job failed', [
                'recipient_id' => $this->recipientId,
                'error' => $e->getMessage(),
            ]);

            $recipient->update([
                'sms_status' => 'FAILED',
                'sms_error' => $e->getMessage(),
            ]);

            $this->updateRecipientStatus($this->recipientId, $this->campaignId);
        }
    }

    public function failed(\Throwable $exception): void
    {
        $recipient = NotificationCampaignRecipient::find($this->recipientId);
        if ($recipient) {
            $recipient->update([
                'sms_status' => 'FAILED',
                'sms_error' => 'Job falló después de ' . $this->tries . ' intentos',
            ]);

            $this->updateRecipientStatus($this->recipientId, $this->campaignId);
        }
    }
}
