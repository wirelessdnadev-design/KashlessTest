<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\NotificationCampaign;
use App\Models\NotificationCampaignRecipient;
use Illuminate\Support\Facades\Log;

class SendCampaignNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 120;

    public function __construct(public string $campaignId)
    {
    }

    public function handle(): void
    {
        $campaign = NotificationCampaign::find($this->campaignId);

        if (!$campaign) {
            Log::error('Campaign not found', ['campaign_id' => $this->campaignId]);
            return;
        }

        $recipients = NotificationCampaignRecipient::where('campaign_id', $this->campaignId)
            ->where('status', 'PENDING')
            ->orderBy('id')
            ->get();

        $delay = 0;

        foreach ($recipients as $recipient) {
            if ($campaign->send_email) {
                SendEmailNotificationJob::dispatch($recipient->id, $campaign->id)
                    ->delay(now()->addSeconds($delay));
                $delay += 12;
            }

            if ($campaign->send_sms) {
                SendSmsNotificationJob::dispatch($recipient->id, $campaign->id)
                    ->delay(now()->addSeconds(2));
            }

            if ($campaign->send_whatsapp) {
                SendWhatsappNotificationJob::dispatch($recipient->id, $campaign->id)
                    ->delay(now()->addSeconds(2));
            }
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('Campaign job failed', [
            'campaign_id' => $this->campaignId,
            'error' => $exception->getMessage(),
        ]);

        $campaign = NotificationCampaign::find($this->campaignId);
        if ($campaign) {
            $campaign->update(['status' => 'FAILED']);
        }
    }
}
