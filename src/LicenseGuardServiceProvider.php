<?php

namespace Salesinno\LicenseGuard;

use Illuminate\Support\ServiceProvider;
use Salesinno\LicenseGuard\Console\ActivateLicenseCommand;
use Salesinno\LicenseGuard\Http\Middleware\EnsureLicenseIsValid;

class LicenseGuardServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/license-guard.php', 'license-guard');
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'license-guard');
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        $this->publishes([
            __DIR__ . '/../config/license-guard.php' => config_path('license-guard.php'),
        ], 'license-guard-config');

        // Apply the check to both browser and API traffic without editing the host app's Kernel.
        $this->app->booted(function (): void {
            $router = $this->app['router'];
            foreach (['web', 'api'] as $group) {
                $router->pushMiddlewareToGroup($group, EnsureLicenseIsValid::class);
            }
        });

        if ($this->app->runningInConsole()) {
            $this->commands([ActivateLicenseCommand::class]);
        }
    }
}
