<?php

namespace App\Jobs\Traits;

use App\Models\NotificationCampaign;
use App\Models\NotificationCampaignRecipient;
use Illuminate\Support\Facades\DB;

/**
 * Trait para manejar la actualziacion del notificationRecipient
 * por canal y general , asi como los errores de los respectivos canales
 * @author Ian labrada
 * @date 2026-01-07
 * @version 1.0.0
 */

trait UpdatesRecipientStatus
{
    protected function updateRecipientStatus(string $recipientId, string $campaignId): void
    {
        DB::transaction(function () use ($recipientId, $campaignId) {
            $recipient = NotificationCampaignRecipient::lockForUpdate()->find($recipientId);
            $campaign = NotificationCampaign::find($campaignId);

            if (!$recipient || !$campaign)
                return;

            $allCompleted = true;

            if ($campaign->send_email) {
                if (!in_array($recipient->email_status, ['SENT', 'FAILED', 'SKIPPED']))
                    $allCompleted = false;
            }

            if ($campaign->send_sms) {
                if (!in_array($recipient->sms_status, ['SENT', 'FAILED', 'SKIPPED']))
                    $allCompleted = false;
            }

            if ($campaign->send_whatsapp) {
                if (!in_array($recipient->whatsapp_status, ['SENT', 'FAILED', 'SKIPPED']))
                    $allCompleted = false;
            }

            if (!$allCompleted) {
                return;
            }

            $anySent = ($recipient->email_status === 'SENT') ||
                ($recipient->sms_status === 'SENT') ||
                ($recipient->whatsapp_status === 'SENT');

            $status = $anySent ? 'SENT' : 'FAILED';

            $errors = [];
            if ($recipient->email_status === 'FAILED')
                $errors[] = "Email: {$recipient->email_error}";

            if ($recipient->sms_status === 'FAILED')
                $errors[] = "SMS: {$recipient->sms_error}";

            if ($recipient->whatsapp_status === 'FAILED')
                $errors[] = "WhatsApp: {$recipient->whatsapp_error}";

            $recipient->update([
                'status' => $status,
                'sent_at' => $anySent ? now() : null,
                'error_message' => !empty($errors) ? implode('; ', $errors) : null,
            ]);

            if ($status === 'SENT') {
                $campaign->increment('sent_count');
            } else {
                $campaign->increment('failed_count');
            }

            $pendingCount = NotificationCampaignRecipient::where('campaign_id', $campaign->id)
                ->where('status', 'PENDING')
                ->count();

            if ($pendingCount === 0)
                $campaign->update(['status' => 'SENT']);
        });
    }
}
