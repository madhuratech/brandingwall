<?php

namespace App\Providers;
use PDO;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Models\Zone;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);

        $registrar = new \App\Routing\ResourceRegistrar($this->app['router']);

        $this->app->bind('Illuminate\Routing\ResourceRegistrar', function () use ($registrar) {
            return $registrar;
        });
        
        view()->composer('*', function ($view) {
            $currentLocation = Zone::where('zone_id', session('zone_id'))->first();
            $view->with('currentLocation', $currentLocation);
        });

        View::composer('user.flashsales.show', function ($view) {
            $view->with('thisLevelAvailable', function ($flashsale, $level) {
                if ($level->level_order === 1) {
                    return true;
                }
                
                $previousLevels = $flashsale->levels
                    ->where('level_order', '<', $level->level_order)
                    ->where('is_active', true);
                    
                foreach ($previousLevels as $prevLevel) {
                    if ($prevLevel->available_slots > 0) {
                        return false;
                    }
                }
                
                return true;
            });
        });
    }
}