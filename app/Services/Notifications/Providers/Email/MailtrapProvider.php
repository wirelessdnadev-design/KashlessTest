<?php

namespace App\Services\Notifications\Providers\Email;

use App\Services\Notifications\Contracts\NotificationChannelInterface;
use Illuminate\Support\Facades\Mail;

/**
 * Provider de Email usando Mailtrap (para desarrollo)
 * Los emails no llegan realmente, se capturan en Mailtrap
 *
 * @package App\Services\Notifications\Providers\Email
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-29
 */
class MailtrapProvider implements NotificationChannelInterface
{
    public function send(string $to, string $subject, string $message, array $data = []): bool
    {
        try {
            Mail::send([], [], function ($mail) use ($to, $subject, $message, $data) {
                $mail->to($to)
                    ->subject($subject)
                    ->html($message);

                if (isset($data['from'])) {
                    $mail->from($data['from']);
                }

                if (isset($data['cc'])) {
                    $mail->cc($data['cc']);
                }

                if (isset($data['bcc'])) {
                    $mail->bcc($data['bcc']);
                }

                if (isset($data['attachments'])) {
                    foreach ($data['attachments'] as $attachment) {
                        $mail->attach($attachment);
                    }
                }
            });
            sleep(5);

            return true;
        } catch (\Throwable $e) {
            \Log::error('Mailtrap email failed', [
                'to' => $to,
                'subject' => $subject,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
}
