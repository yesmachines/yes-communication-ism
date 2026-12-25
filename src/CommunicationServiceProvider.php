<?php

namespace YesCommunication\Communication_v8;

use Illuminate\Support\ServiceProvider;

class CommunicationServiceProvider extends ServiceProvider
{
    /**
     * Register package services and merge default configuration.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/communication.php',
            'communication'
        );
    }

    /**
     * Bootstrap package resources.
     */
    public function boot(): void
    {
        $this->loadRoutesFrom(
            __DIR__.'/../routes/api.php'
        );
        $this->loadViewsFrom(
            __DIR__.'/../resources/views',
            'communication'
        );
        if (config('communication.load_migrations', true)) {
            $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        }

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/communication.php' => config_path('communication.php'),
            ], 'communication-config');

            $this->publishes([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'communication-migrations');

            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/communication'),
            ], 'communication-views');
        }

    }
}
