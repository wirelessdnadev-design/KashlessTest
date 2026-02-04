<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Notifications\Notifier;

/**
 * Proveedor de servicios para notificaciones
 *
 * @package App\Providers
 * @author Ian Labrada
 * @version 1.0.0
 * @date 2024-12-29
 */

class NotificationServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(Notifier::class, function ($app) {
            $emailProviderClass = config('notifications.email_provider');
            $smsProviderClass = config('notifications.sms_provider');
            $whatsappProviderClass = config('notifications.whatsapp_provider');

            $emailProvider = $emailProviderClass ? app($emailProviderClass) : null;
            $smsProvider = $smsProviderClass ? app($smsProviderClass) : null;
            $whatsappProvider = $whatsappProviderClass ? app($whatsappProviderClass) : null;

            return new Notifier($emailProvider, $smsProvider, $whatsappProvider);
        });
    }
}
