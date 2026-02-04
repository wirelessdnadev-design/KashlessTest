<?php

namespace App\Services\Notifications\Providers\Sms;

use App\Services\Notifications\Contracts\NotificationChannelInterface;
use Illuminate\Support\Facades\Log;

/**
 * Provider de SMS usando Log (para desarrollo local)
 * En producción reemplazar con TwilioProvider o AwsSnsProvider
 *
 * @package App\Services\Notifications\Providers\Sms
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-29
 */
class LogSmsProvider implements NotificationChannelInterface
{
    public function send(string $to, string $subject, string $message, array $data = []): bool
    {
        Log::channel('daily')->info("
        ╔══════════════════════════════════════════════════════════
        ║ SMS NOTIFICATION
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
