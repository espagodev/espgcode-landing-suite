<?php

namespace Espgcode\LandingSuite;

use Illuminate\Support\ServiceProvider;

class LandingSuiteServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/landing-suite.php', 'landing-suite');

        $this->commands([
            \Espgcode\LandingSuite\Console\InstallLandingSuiteCommand::class,
        ]);
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../routes/admin.php');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'landing-suite');
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        // Config
        $this->publishes([
            __DIR__ . '/../config/landing-suite.php' => config_path('landing-suite.php'),
        ], 'espgcode-landing-suite-config');

        // Views
        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/landing-suite'),
        ], 'espgcode-landing-suite-views');

        // Migrations
        $this->publishes([
            __DIR__ . '/../database/migrations' => database_path('migrations'),
        ], 'espgcode-landing-suite-migrations');

        // Seeders (optional publish)
        $this->publishes([
            __DIR__ . '/../database/seeders' => database_path('seeders/vendor/espgcode/landing-suite'),
        ], 'espgcode-landing-suite-seeders');

        // Assets placeholder (when we add CSS/JS)
        $this->publishes([
            __DIR__ . '/../public' => public_path('vendor/espgcode/landing-suite'),
        ], 'espgcode-landing-suite-assets');
    }
}
