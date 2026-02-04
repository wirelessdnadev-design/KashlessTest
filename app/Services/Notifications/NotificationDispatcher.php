<?php

namespace App\Services\Notifications;

use App\Models\NotificationTemplate;
use Illuminate\Support\Facades\Log;

/**
 * Servicio para disparar notificaciones basadas en eventos
 *
 * @package App\Services\Notifications
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-30
 */

class NotificationDispatcher
{
    public function __construct(protected Notifier $notifier)
    {
    }

    /**
     * Enviar notificación basada en un evento
     * Envía a TODAS las plantillas activas del mismo evento
     */
    public function dispatch(string $eventType, array $data, ?string $email = null, ?string $phone = null): array
    {
        $templates = NotificationTemplate::active()
            ->byEvent($eventType)
            ->get();

        if ($templates->isEmpty()) {
            Log::warning("No notification template found for event: {$eventType}");
            return [
                'sent' => false,
                'message' => 'No hay plantillas de notificación configuradas para este evento',
            ];
        }

        $allResults = [];
        $sentCount = 0;

        foreach ($templates as $template) {
            $content = $template->replaceVariables($data);
            $results = [];

            if ($template->send_email && $email) {
                $results['email'] = $this->notifier->email(
                    $email,
                    $content['subject'],
                    $content['message']
                );
            }

            if ($template->send_sms && $phone) {
                $results['sms'] = $this->notifier->sms(
                    $phone,
                    $content['message']
                );
            }

            if ($template->send_whatsapp && $phone) {
                $results['whatsapp'] = $this->notifier->whatsapp(
                    $phone,
                    $content['message']
                );
            }

            if (!empty($results)) {
                $sentCount++;
                $allResults[] = [
                    'template' => $template->name,
                    'channels' => $results,
                ];
            }
        }

        return [
            'sent' => $sentCount > 0,
            'templates_sent' => $sentCount,
            'results' => $allResults,
        ];
    }
}
