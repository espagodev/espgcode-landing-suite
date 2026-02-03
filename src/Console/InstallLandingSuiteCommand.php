<?php

namespace Espgcode\LandingSuite\Console;

use Illuminate\Console\Command;

class InstallLandingSuiteCommand extends Command
{
    protected $signature = 'espgcode:landing-suite:install {--force : Overwrite existing published files} {--seed : Run permission + demo seeders}';

    protected $description = 'Install espgcode/landing-suite (publish, migrate, optional seed)';

    public function handle(): int
    {
        $force = (bool) $this->option('force');

        $this->info('Publishing config, views and migrations...');
        $this->call('vendor:publish', ['--tag' => 'espgcode-landing-suite-config', '--force' => $force]);
        $this->call('vendor:publish', ['--tag' => 'espgcode-landing-suite-views', '--force' => $force]);
        $this->call('vendor:publish', ['--tag' => 'espgcode-landing-suite-migrations', '--force' => $force]);
        $this->call('vendor:publish', ['--tag' => 'espgcode-landing-suite-assets', '--force' => $force]);
        $this->call('vendor:publish', ['--tag' => 'espgcode-landing-suite-seeders', '--force' => $force]);

        $this->info('Running migrations...');
        $this->call('migrate');

        if ((bool) $this->option('seed')) {
            $this->info('Seeding permissions (and demo data)...');
            $this->call('db:seed', ['--class' => \Espgcode\LandingSuite\Database\Seeders\LandingSuitePermissionSeeder::class]);
            $this->call('db:seed', ['--class' => \Espgcode\LandingSuite\Database\Seeders\LandingSuiteDemoSeeder::class]);
        }

        $this->info('Done.');

        return self::SUCCESS;
    }
}
