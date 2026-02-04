<?php
use App\Services\Notifications\Providers;

return [
    'email_provider'    => env('NOTIFICATION_EMAIL_PROVIDER', Providers\Email\MailtrapProvider::class),
    'sms_provider'      => env('NOTIFICATION_SMS_PROVIDER', Providers\Sms\LogSmsProvider::class),
    'whatsapp_provider' => env('NOTIFICATION_WHATSAPP_PROVIDER', Providers\Whatsapp\LogWhatsappProvider::class),
];
