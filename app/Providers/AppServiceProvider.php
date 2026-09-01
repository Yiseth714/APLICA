<?php

namespace App\Providers;

use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(UrlGenerator $url): void
    {
<<<<<<< HEAD
        if (env('APP_ENV') === 'production') {
=======
        if ($this->app->isProduction()) {
>>>>>>> Despliegue_render
            $url->forceScheme('https');
        }
    }
}
