<?php

namespace App\Services\Notifications\Providers\Whatsapp;

use App\Services\Notifications\Contracts\NotificationChannelInterface;
use Illuminate\Support\Facades\Log;

/**
 * Provider de WhatsApp usando Log (para desarrollo local)
 * En producción reemplazar con TwilioWhatsappProvider o WhatsappBusinessProvider
 *
 * @package App\Services\Notifications\Providers\Whatsapp
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-29
 */
class LogWhatsappProvider implements NotificationChannelInterface
{
    public function send(string $to, string $subject, string $message, array $data = []): bool
    {
        Log::channel('daily')->info("
        ╔══════════════════════════════════════════════════════════
        ║ WHATSAPP NOTIFICATION
        ╠══════════════════════════════════════════════════════════
        ║ TO: {$to}
        ║
        ║ MESSAGE:
        ║ {$message}
        ║
        ║ DATA: " . json_encode($data, JSON_PRETTY_PRINT) . "
        ╚══════════════════════════════════════════════════════════
        ");

        return true;
    }
}
