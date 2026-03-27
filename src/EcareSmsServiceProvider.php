<?php

namespace EcareSms;

use Illuminate\Support\ServiceProvider;
use EcareSms\Services\EcareSmsService;

class EcareSmsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/ecaresms.php',
            'ecaresms'
        );

        $this->app->singleton('ecaresms', function ($app) {
            return new EcareSmsService();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/ecaresms.php' => config_path('ecaresms.php'),
        ], 'ecaresms-config');
    }
}
