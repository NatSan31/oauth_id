<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use SocialiteProviders\Manager\SocialiteWasCalled;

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
    public function boot(): void
    {
        // Este evento permite que Laravel reconozca a Discord y Spotify
        Event::listen(function (SocialiteWasCalled $event) {
            
            // Configuración para Discord
            $event->extendConfig('discord', \SocialiteProviders\Discord\Provider::class);
            
            // Configuración para Spotify (ya te lo dejo listo)
            $event->extendConfig('spotify', \SocialiteProviders\Spotify\Provider::class);
            
        });
    }
}