<?php

namespace App\Services\Notifications;

use App\Services\Notifications\Contracts\NotificationChannelInterface;
use \App\Helpers\NotificationHelper;
use Illuminate\Support\Facades\Log;

/**
 * Servicio genérico de notificaciones
 * Soporta email, SMS y WhatsApp con múltiples proveedores
 *
 * @package App\Services\Notifications
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-29
 */

/**
 * Se agrego el NotificationHelper para convertir HTML a texto plano en SMS y WhatsApp
 * Esto mejora la legibilidad de los mensajes en esos canales
 * @author Ian Labrada
 * @date 2026-01-05
 * @version 1.0.1
 */
class Notifier
{
    protected $emailProvider;
    protected $smsProvider;
    protected $whatsappProvider;

    public function __construct(
        ?NotificationChannelInterface $emailProvider = null,
        ?NotificationChannelInterface $smsProvider = null,
        ?NotificationChannelInterface $whatsappProvider = null
    ) {
        $this->emailProvider = $emailProvider;
        $this->smsProvider = $smsProvider;
        $this->whatsappProvider = $whatsappProvider;
    }

    public function email(string $to, string $subject, string $message, array $data = []): bool
    {
        if (!$this->emailProvider) {
            Log::warning('Email provider not configured');
            return false;
        }

        try {
            return $this->emailProvider->send($to, $subject, $message, $data);
        } catch (\Throwable $e) {
            Log::error('Email notification failed', [
                'to' => $to,
                'subject' => $subject,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function sms(string $to, string $message, array $data = []): bool
    {
        if (!$this->smsProvider) {
            Log::warning('SMS provider not configured');
            return false;
        }

        try {
            $plainText = NotificationHelper::htmlToPlainText($message);
            return $this->smsProvider->send($to, '', $plainText, $data);
        } catch (\Throwable $e) {
            Log::error('SMS notification failed', [
                'to' => $to,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function whatsapp(string $to, string $message, array $data = []): bool
    {
        if (!$this->whatsappProvider) {
            Log::warning('WhatsApp provider not configured');
            return false;
        }

        try {
            $plainText = NotificationHelper::htmlToWhatsAppText($message);
            return $this->whatsappProvider->send($to, '', $plainText, $data);
        } catch (\Throwable $e) {
            Log::error('WhatsApp notification failed', [
                'to' => $to,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function broadcast(string $email, string $phone, string $subject, string $message, array $data = []): array
    {
        return [
            'email' => $this->email($email, $subject, $message, $data),
            'sms' => $this->sms($phone, $message, $data),
            'whatsapp' => $this->whatsapp($phone, $message, $data),
        ];
    }

    public function setEmailProvider(NotificationChannelInterface $provider): self
    {
        $this->emailProvider = $provider;
        return $this;
    }

    public function setSmsProvider(NotificationChannelInterface $provider): self
    {
        $this->smsProvider = $provider;
        return $this;
    }

    public function setWhatsappProvider(NotificationChannelInterface $provider): self
    {
        $this->whatsappProvider = $provider;
        return $this;
    }
}
