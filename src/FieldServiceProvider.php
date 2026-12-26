<?php

namespace Naif\ToggleSwitchField;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Laravel\Nova\Events\ServingNova;
use Laravel\Nova\Nova;

class FieldServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Nova::serving(function (ServingNova $event) {
            Nova::script('toggle-switch-field', __DIR__.'/../dist/js/field.js');
            Nova::style('toggle-switch-field', __DIR__.'/../dist/css/field.css');
        });

        $this->app->booted(function () {
            $this->routes();
        });
    }

    /**
     * Register the field's routes.
     */
    protected function routes(): void
    {
        if ($this->app->routesAreCached()) {
            return;
        }

        // "nova:api" is Nova's API middleware group (config('nova.api_middleware')):
        // the web/session stack plus Nova's Authenticate and Authorize middleware.
        Route::middleware('nova:api')
            ->prefix('nova-vendor/naif/toggle-switch-field')
            ->group(__DIR__.'/../routes/api.php');
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }
}
