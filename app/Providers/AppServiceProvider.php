<?php

namespace App\Providers;

use App\Models\Artist;
use App\Models\Fan;
use Illuminate\Support\Facades\Gate;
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
    public function boot(): void
    {
        Gate::define('artist-id', function(Artist $authArtist, $id){
            return $authArtist->id === $id;
        });

        Gate::define('fan-id', function(Fan $authFan, $id){
            return $authFan->id === $id;
        });
    }
}
