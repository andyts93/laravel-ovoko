<?php

namespace Andyts93\LaravelOvoko;

use Andyts93\LaravelOvoko\Services\OvokoRestApiService;
use Illuminate\Support\ServiceProvider;

class OvokoServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/config/ovoko.php' => config_path('ovoko.php'),
        ], 'ovoko-config');

        $this->publishesMigrations([
            __DIR__ . '/database/migrations' => database_path('migrations')
        ], 'ovoko-migrations');

//        if ($this->app->runningInConsole()) {
//            $this->commands([
//                EbaySetupCommand::class,
//            ]);
//        }

        $this->mergeConfigFrom(__DIR__ . '/config/ovoko.php', 'ovoko');
    }

    public function register(): void
    {
        $this->app->singleton(OvokoRestApiService::class, function ($app) {
            return new OvokoRestApiService();
        });

        $this->app->alias(OvokoRestApiService::class, 'ovoko-api');
    }

    public function provides(): array
    {
        return [
            OvokoRestApiService::class,
            'ovoko-api'
        ];
    }
}
