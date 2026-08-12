<?php

namespace App\Providers;
use App\Models\Zone;
use App\Observers\ZoneObserver;
use Illuminate\Support\ServiceProvider;
use App\Models\Equipement;
use App\Models\Signalement;
use App\Observers\EquipementObserver;
use App\Observers\SignalementObserver;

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
        Zone::observe(ZoneObserver::class);
        Equipement::observe(EquipementObserver::class);
        Signalement::observe(SignalementObserver::class);
    }
}
