<?php

namespace App\Services\Notifications\Contracts;

/**
 * Interfaz para canales de notificación
 *
 * @package App\Services\Notifications\Contracts
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-29
 */

interface NotificationChannelInterface
{
    public function send(string $to, string $subject, string $message, array $data = []): bool;
}
