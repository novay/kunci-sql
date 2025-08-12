<?php

namespace Novay\KunciSql;

use Illuminate\Support\ServiceProvider;
use Novay\KunciSql\Commands\ReDecryptCommand;
use Novay\KunciSql\Commands\ReEncryptCommand;

/**
 * Service provider for registering configuration, commands, and helper bindings.
 *
 * This service provider handles the registration of the package's configuration
 * file, Artisan commands, and merges the configuration into the application.
 *
 * @package Novay\KunciSql
 */
class KunciSqlServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * Publishes the package configuration file and registers Artisan commands
     * when running in the console environment.
     *
     * @return void
     */
    public function boot(): void
    {
        // Publish config
        $this->publishes([
            __DIR__ . '/../config/kunci-sql.php' => config_path('kunci-sql.php'),
        ], 'config');

        // Register command
        if ($this->app->runningInConsole()) {
            $this->commands([
                ReEncryptCommand::class,
                ReDecryptCommand::class,
            ]);
        }
    }

    /**
     * Register any application services.
     *
     * Merges the package configuration file into the application's configuration.
     *
     * @return void
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/kunci-sql.php', 'kunci-sql');
    }
}