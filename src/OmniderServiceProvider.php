<?php

declare(strict_types=1);

namespace Omnider\Laravel;

use Illuminate\Support\ServiceProvider;

final class OmniderServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/omnider.php', 'omnider');

        $this->app->singleton(Client::class, function ($app): Client {
            $config = $app['config']['omnider'];

            return new Client(
                apiKey: (string) ($config['api_key'] ?? ''),
                options: [
                    'base_uri' => (string) ($config['base_uri'] ?? 'https://rest.omnider.com'),
                    'timeout' => (float) ($config['timeout'] ?? 30),
                ],
            );
        });

        $this->app->alias(Client::class, 'omnider');
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/omnider.php' => config_path('omnider.php'),
            ], 'omnider-config');
        }
    }
}
