<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Notifications\Notifier;
use App\Services\Notifications\Providers\Email\MailtrapProvider;
use App\Services\Notifications\Providers\Sms\LogSmsProvider;
use App\Services\Notifications\Providers\Whatsapp\LogWhatsappProvider;
use App\Models\FieldRental;
use App\Observers\FieldRentalObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(Notifier::class, function ($app) {
            return new Notifier(
                new MailtrapProvider(),
                new LogSmsProvider(),
                new LogWhatsappProvider()
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        FieldRental::observe(FieldRentalObserver::class);
    }
}
